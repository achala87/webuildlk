<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Organizations;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function article(string $slug, string $title, array $category): Article
    {
        return Article::create([
            'title' => $title, 'slug' => $slug, 'acontent' => "<p>Body of $slug</p>",
            'user_id' => User::factory()->create()->id, 'category' => json_encode($category),
            'seo_description' => 'About', 'seo_keywords' => 'x', 'language' => 'en', 'image' => 'image/a.jpg',
        ]);
    }

    public function test_static_pages_render_in_both_languages()
    {
        foreach (['home', 'centralized-cities-environment', 'value-added-economy', 'anti-corruption', 'about-us',
            'national-timeline-srilanka', 'national-dashboard-srilanka', 'articles', 'list-organizations', 'login', 'register', 'forgot-password', 'privacy-policy', 'terms-of-service'] as $page) {
            foreach (['en', 'si'] as $language) {
                $this->get("/$language/$page")->assertOk();
            }
        }
        $this->get('/coming-soon')->assertOk();
        $this->get('/not-a-page')->assertNotFound();
    }

    public function test_organizations_are_listed()
    {
        Organizations::create(['title' => 'Test Authority', 'district' => 'Kandy', 'org_type' => 'Government']);
        $this->get('/en/list-organizations')->assertOk()->assertSee('Test Authority')->assertSee('Kandy');
        $this->get('/en/view-organization-rating-review/Test+Authority')->assertOk()->assertSee('Government');
    }

    public function test_articles_can_be_searched_and_filtered()
    {
        $this->article('trees', 'Planting trees', ['Environment']);
        $this->article('votes', 'Counting votes', ['Politics']);
        $this->get('/en/article_search?search_term=trees')->assertOk()->assertSee('Planting trees')->assertDontSee('Counting votes');
        $this->get('/en/article_search/Politics')->assertOk()->assertSee('Counting votes')->assertDontSee('Planting trees');
        $this->get('/en/read-article/trees')->assertOk()->assertSee('Body of trees');
        $this->get('/en/read-article/unknown')->assertNotFound();
    }

    public function test_pledge_can_be_saved_twice_without_repeats()
    {
        $user = User::factory()->create();
        $pledge = (string) \Illuminate\Support\Str::uuid();
        foreach ([1, 2] as $time) {
            $this->actingAs($user)->post('/en/make-pledge', ['pledge' => [$pledge]])
                ->assertRedirect('/en/anti-corruption')->assertSessionHas('sucessrating');
        }
        $this->assertDatabaseCount('user_pledges', 1);
    }

    public function test_organization_can_be_added_and_rated()
    {
        // Change history is off for tests by default; turn it on as on the live site
        config(['audit.console' => true]);
        $user = User::factory()->create();

        $this->actingAs($user)->post('/en/post-organization', ['title' => 'New Office', 'district' => 'Galle', 'org_type' => 'Government'])
            ->assertRedirect('/en/list-organizations');
        $org = Organizations::where('title', 'New Office')->firstOrFail();
        $this->assertDatabaseHas('audits', ['event' => 'created', 'user_id' => $user->id]);

        $this->actingAs($user)->post('/en/add_org_rating', [
            'tokenid' => \Illuminate\Support\Facades\Crypt::encryptString($org->id), 'description' => 'Quick service',
            'from' => '2026-12-01', 'to' => '2026-12-02', 'officers' => 'Front desk', 'service_requested' => 'Licence',
            'service_recieved' => 'Licence', 'service_quality' => 80, 'process_clarity' => 70, 'efficiency_timeliness' => 60,
            'no_days' => 1, 'correct_information' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('organization_reviews', ['organization_id' => $org->id, 'description' => 'Quick service']);
    }

    public function test_evidence_upload_needs_login_and_a_safe_file_type()
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $file = fn ($name, $mime) => ['evidence' => [\Illuminate\Http\UploadedFile::fake()->create($name, 20, $mime)]];

        $this->postJson('/en/upload-evidence', $file('a.pdf', 'application/pdf'))->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        $this->postJson('/en/upload-evidence', $file('a.php', 'application/x-php'))->assertUnprocessable();
        $path = $this->postJson('/en/upload-evidence', $file('a.pdf', 'application/pdf'))->assertOk()->json('0.path');
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
    }

    public function test_analytics_waits_for_consent_and_policies_are_linked()
    {
        $page = $this->get('/en/home')->assertSee('/en/privacy-policy')->assertSee('/en/terms-of-service')->assertSee('Accept analytics');
        $this->assertStringNotContainsString('<script async src="https://www.googletagmanager', $page->getContent());
    }
}
