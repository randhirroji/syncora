<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_the_application_returns_a_successful_response()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('site/img/logo2.png', false);
        $response->assertDontSee('admin/img/logo.png', false);

        $styleCss = file_get_contents(public_path('site/css/style.css'));
        $this->assertStringContainsString('max-height: 44px;', $styleCss);
        $this->assertStringContainsString('padding-right: 24px;', $styleCss);
    }
}
