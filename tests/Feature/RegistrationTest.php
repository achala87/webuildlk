<?php

namespace Tests\Feature;

use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get('/en/register');

        $response->assertStatus(200);
    }

    private function register(array $extra = [], int $seconds = 10)
    {
        $check = \App\Http\Middleware\BlockSignupBots::stamp();
        $this->travel($seconds)->seconds();

        return $this->post('/en/register', $extra + [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'form_check' => $check,
            'website' => '',
        ]);
    }

    public function test_new_users_can_register()
    {
        $response = $this->register(['contact_no' => '+94 77 123 4567', 'address' => '12/3, Temple Road, Kandy']);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_bot_sign_ups_are_blocked()
    {
        $this->register(['website' => 'https://spam.example'])->assertSessionHasErrors('email');
        $this->register(['form_check' => ''])->assertSessionHasErrors('email');
        $this->register([], 1)->assertSessionHasErrors('email');
        $this->register([], 50000)->assertSessionHasErrors('email');
        $this->register(['name' => 'Look <a href=x>here</a>'])->assertSessionHasErrors('name');
        $this->register(['contact_no' => 'Marketing'])->assertSessionHasErrors('contact_no');
        $this->register(['address' => 'https://spam.example'])->assertSessionHasErrors('address');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_people_return_to_where_they_were_and_never_to_a_sign_in_page()
    {
        $this->get('/en/list-organizations');
        $this->get('/en/register');
        $this->get('/en/register');
        $this->register()->assertRedirect('/en/list-organizations')->assertSessionHas('success');
        $this->get('/si/login')->assertRedirect('/si/home');
    }
}
