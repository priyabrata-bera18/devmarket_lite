<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Custom404PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_existent_url_returns_terminal_404_page(): void
    {
        $response = $this->get('/this-route-definitely-does-not-exist-404');

        $response->assertStatus(404)
            ->assertSee('devmarket@lite:~/pages$')
            ->assertSee('make 404')
            ->assertSee('404 NOT FOUND')
            ->assertSee('make help')
            ->assertSee('Skip')
            ->assertSee('assets/css/errors/404.css', false)
            ->assertSee('assets/js/errors/404.js', false)
            ->assertSee(route('home.index'), false)
            ->assertSee(route('projects.index'), false)
            ->assertSee(route('categories'), false)
            ->assertSee(route('technologies.index'), false)
            ->assertSee(route('about.about'), false);
    }

    public function test_valid_homepage_is_unaffected(): void
    {
        $this->get('/')->assertOk();
    }
}
