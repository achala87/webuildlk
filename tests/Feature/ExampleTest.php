<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_root_redirects_to_english_home()
    {
        $this->get('/')->assertRedirect('en/home');
    }

    public function test_home_page_renders()
    {
        $response = $this->get('/en/home');

        $response->assertStatus(200);
    }
}
