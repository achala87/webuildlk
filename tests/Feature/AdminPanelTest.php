<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Organization_Reviews;
use App\Models\Organizations;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_superuser' => 1]);
    }

    private function article(User $user): Article
    {
        return Article::create([
            'title' => 'Original title',
            'acontent' => str_repeat('Original content. ', 5),
            'user_id' => $user->id,
            'slug' => 'original-title',
            'language' => 'en',
            'category' => json_encode(['Economy']),
        ]);
    }

    private function review(User $user): Organization_Reviews
    {
        $organizationId = DB::table('organizations')->insertGetId([
            'title' => 'Test Organization',
            'created_at' => now(),
            'updated_at' => now(),
        ] + $this->requiredDefaults('organizations', ['title']));

        $reviewId = DB::table('organization_reviews')->insertGetId([
            'description' => 'Slow service at the counter',
            'created_by_user_id' => $user->id,
            'organization_id' => $organizationId,
            'status' => 0,
            'meta_data' => json_encode(['admin' => 1, 'executive' => 0, 'political' => 0]),
            'created_at' => now(),
            'updated_at' => now(),
        ] + $this->requiredDefaults('organization_reviews', ['description', 'created_by_user_id', 'organization_id', 'status', 'meta_data']));

        return Organization_Reviews::findOrFail($reviewId);
    }

    /** Placeholder values for NOT NULL columns without defaults (SQLite test database). */
    private function requiredDefaults(string $table, array $except): array
    {
        $defaults = [];
        foreach (DB::select("PRAGMA table_info('{$table}')") as $column) {
            if ($column->notnull && $column->dflt_value === null && ! $column->pk
                && ! in_array($column->name, [...$except, 'created_at', 'updated_at'], true)) {
                $defaults[$column->name] = str_contains(strtolower($column->type), 'int') ? 0 : 'x';
            }
        }

        return $defaults;
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login', 'en'));
        $this->get('/audits')->assertRedirect(route('login', 'en'));
    }

    public function test_non_admin_users_are_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/articles')->assertForbidden();
        $this->actingAs($user)->get('/audits')->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->admin();
        $article = $this->article($admin);
        $review = $this->review($admin);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Articles');
        $this->actingAs($admin)->get('/admin/articles')->assertOk()->assertSee('Original title');
        $this->actingAs($admin)->get('/admin/articles?search=Original&sort=title&direction=asc')->assertOk()->assertSee('Original title');
        $this->actingAs($admin)->get('/admin/articles/create')->assertOk();
        $this->actingAs($admin)->get("/admin/articles/{$article->id}/edit")->assertOk()->assertSee('original-title');
        $this->actingAs($admin)->get('/admin/organization-reviews')->assertOk()->assertSee('Test Organization');
        $this->actingAs($admin)->get("/admin/organization-reviews/{$review->id}/edit")->assertOk()->assertSee('Slow service');
        $this->actingAs($admin)->get('/audits')->assertOk();
    }

    public function test_admin_can_create_an_article_with_an_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/articles', [
            'title' => 'New article',
            'acontent' => '<p>'.str_repeat('Body text. ', 10).'</p>',
            'image' => UploadedFile::fake()->image('cover.jpg'),
            'category' => 'Economy,Politics',
            'seo_keywords' => 'economy,srilanka',
            'slug' => 'new-article',
            'language' => 'si',
        ])->assertRedirect('/admin/articles')->assertSessionHasNoErrors();

        $article = Article::where('slug', 'new-article')->firstOrFail();
        $this->assertSame(['Economy', 'Politics'], json_decode($article->category, true));
        $this->assertSame('si', $article->language);
        $this->assertSame($admin->id, (int) $article->user_id);
        Storage::disk('public')->assertExists($article->image);
    }

    public function test_article_validation(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/articles', ['title' => '', 'acontent' => 'short'])
            ->assertSessionHasErrors(['title', 'acontent']);
    }

    public function test_admin_can_update_and_delete_an_article(): void
    {
        $admin = $this->admin();
        $article = $this->article($admin);

        $this->actingAs($admin)->put("/admin/articles/{$article->id}", [
            'title' => 'Updated title',
            'acontent' => str_repeat('Updated content. ', 5),
            'category' => 'Environment',
            'slug' => 'updated-title',
            'language' => 'en',
        ])->assertRedirect("/admin/articles/{$article->id}/edit")->assertSessionHasNoErrors();

        $article->refresh();
        $this->assertSame('Updated title', $article->title);
        $this->assertSame('0', (string) $article->image, 'image is kept when no new file is uploaded');

        $this->actingAs($admin)->delete("/admin/articles/{$article->id}")->assertRedirect('/admin/articles');
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_can_process_a_review(): void
    {
        $admin = $this->admin();
        $review = $this->review($admin);

        $this->actingAs($admin)->put("/admin/organization-reviews/{$review->id}", [
            'status' => '1',
            'remarks' => 'Forwarded to the ministry',
        ])->assertRedirect("/admin/organization-reviews/{$review->id}/edit")->assertSessionHasNoErrors();

        $review->refresh();
        $this->assertSame(1, (int) $review->status);
        $this->assertSame($admin->id, (int) $review->reviewer_id);
        $remarks = json_decode($review->remarks, true);
        $this->assertSame('Forwarded to the ministry', $remarks[0]['remark']);

        $this->actingAs($admin)->get("/admin/organization-reviews/{$review->id}/edit")->assertSee('Forwarded to the ministry');

        $this->actingAs($admin)->delete("/admin/organization-reviews/{$review->id}")->assertRedirect('/admin/organization-reviews');
        $this->assertDatabaseMissing('organization_reviews', ['id' => $review->id]);
    }

    public function test_users_page_lists_accounts_for_admins_only()
    {
        $admin = $this->admin();
        $member = User::factory()->create(['name' => 'Nimali Silva', 'email' => 'nimali@example.com']);
        User::factory()->create(['name' => 'Quiet Person']);
        DB::table('user_pledges')->insert(['user_id' => $member->id, 'pledge_id' => 'p1']);

        $this->get('/admin/users')->assertRedirect();
        $this->actingAs($member)->get('/admin/users')->assertForbidden();
        $this->actingAs($admin)->get('/admin/users?sort=pledges')->assertOk()->assertSee('Nimali Silva')->assertSee('Quiet Person');
        $this->actingAs($admin)->get('/admin/users?show=active')->assertSee('Nimali Silva')->assertDontSee('Quiet Person');
        $this->actingAs($admin)->get('/admin/users?search=nimali@')->assertSee('Nimali Silva')->assertDontSee('Quiet Person');
        $this->actingAs($admin)->get('/admin/users?show=google')->assertDontSee('Nimali Silva');
    }
}
