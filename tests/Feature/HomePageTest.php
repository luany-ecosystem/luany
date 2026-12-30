<?php

namespace Tests\Feature;

use Luany\Core\Http\Request;
use Luany\Framework\Http\Kernel;
use Luany\Framework\Testing\TestCase;

/**
 * Requests go through the whole application, without a web server.
 * More: https://docs.luany.dev/testing · new test: luany make:test Feature/Post
 */
class HomePageTest extends TestCase
{
    public function test_home_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('is ready.')
            ->assertSeeHtml('images/luany-mark-64.webp');
    }

    /** Visitors and crawlers that only read pages get no session: no file, no cookie. */
    public function test_reading_pages_opens_no_session(): void
    {
        foreach (['/', '/does-not-exist'] as $uri) {
            $app    = $this->createApplication(); // with PHP's own session, not the one tests use
            $kernel = $app->make(Kernel::class);
            $kernel->boot();
            $kernel->handle(new Request('GET', $uri, server: ['REMOTE_ADDR' => '127.0.0.1']));

            $this->assertFalse($app->make('session')->isStarted(), $uri);
        }
    }

    public function test_unknown_page_renders_the_404_view(): void
    {
        $this->get('/does-not-exist')->assertNotFound()->assertSee('Page not found');
    }

    public function test_an_expired_form_gets_a_page_of_the_application(): void
    {
        $this->withoutCsrfToken()->post('/')->assertStatus(419)->assertSee('This page has expired');
    }
}
