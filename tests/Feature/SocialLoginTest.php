<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialUser;
use Tests\TestCase;

class SocialLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://localhost', 'services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
    }

    private function signIn(string $id, string $email, $verified = true, string $provider = 'google')
    {
        $person = (new SocialUser)->setRaw(['email_verified' => $verified])->map(['id' => $id, 'name' => 'Nimal Perera', 'email' => $email]);
        $driver = \Mockery::mock();
        $driver->shouldReceive('user')->andReturn($person);
        Socialite::shouldReceive('driver')->with($provider)->andReturn($driver);

        return $this->get("/auth/$provider/callback?code=abc&state=x");
    }

    public function test_buttons_only_show_when_keys_are_set()
    {
        $this->get('/en/login')->assertSee('Continue with Google')->assertDontSee('Continue with Apple');
        $this->get('/auth/apple')->assertNotFound();
        config(['services.google.client_secret' => null]);
        $this->get('/en/register')->assertOk()->assertDontSee('Continue with Google');
    }

    public function test_redirects_to_google_and_from_other_hosts_to_the_main_address()
    {
        $this->assertStringStartsWith('https://accounts.google.com/', $this->get('/auth/google')->headers->get('Location'));
        $this->get('http://www.other.test/auth/google?language=si')->assertRedirect('http://localhost/auth/google?language=si');
    }

    public function test_redirects_to_apple_with_a_signed_configuration()
    {
        openssl_pkey_export(openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1']), $key);
        config(['services.apple' => ['client_id' => 'org.buildlk.web', 'client_secret' => null, 'team_id' => 'T', 'key_id' => 'K', 'private_key' => $key, 'redirect' => 'http://localhost/auth/apple/callback']]);
        $this->get('/en/login')->assertSee('Continue with Apple');
        $to = $this->get('/auth/apple')->headers->get('Location');
        $this->assertStringStartsWith('https://appleid.apple.com/auth/authorize', $to);
        $this->assertStringContainsString('response_mode=form_post', $to);
        $this->post('/auth/apple/callback', ['code' => 'c', 'state' => 's', 'user' => '{"name":{"firstName":"A"}}'])->assertStatus(303)->assertRedirect('/auth/apple/callback?code=c&state=s');
    }

    public function test_new_person_gets_a_public_account_and_comes_back_to_it()
    {
        $this->signIn('1', 'Nimal@example.com')->assertRedirect('/en/home');
        $user = User::firstWhere('email', 'nimal@example.com');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->email_verified_at);
        $this->get('/admin')->assertForbidden();
        $this->post('/upload_article_image')->assertForbidden();

        auth()->logout();
        $this->signIn('1', 'changed@example.com');
        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::count());
    }

    public function test_unverified_existing_account_is_claimed_and_its_old_password_stops_working()
    {
        $user = User::factory()->create(['email' => 'a@example.com', 'email_verified_at' => null, 'password' => Hash::make('old-password')]);
        $this->signIn('2', 'a@example.com');
        $this->assertAuthenticatedAs($user);
        $this->assertFalse(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_admin_accounts_and_unconfirmed_emails_are_refused()
    {
        User::factory()->create(['email' => 'boss@example.com', 'is_superuser' => 1]);
        $this->signIn('3', 'boss@example.com')->assertRedirect('/en/login')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->signIn('4', 'someone@example.com', false)->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('social_accounts', 0);
    }

    public function test_cancelling_returns_to_login()
    {
        $this->get('/auth/google/callback?error=access_denied')->assertRedirect('/en/login')->assertSessionHasErrors('email');
    }
}
