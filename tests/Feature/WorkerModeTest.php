<?php

namespace Tests\Feature;

use Luany\Core\Http\Request;
use Luany\Core\Http\Response;
use Luany\Framework\Http\Kernel;
use Luany\Framework\Testing\AssertsNoStateLeaks;
use Luany\Framework\Testing\Visit;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * Worker mode (FrankenPHP) keeps one booted app for many requests.
 * StateLeakDetector plays these visits three times and fails if anything
 * from one visitor is still there for the next.
 *
 * Add your own flows as you build them: log in, put something in the
 * session, use a different locale per round, and check what a guest sees.
 */
class WorkerModeTest extends TestCase
{
    use AssertsNoStateLeaks;

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function test_no_state_leaks_between_requests(): void
    {
        $_COOKIE = [];
        $app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
        $app->make(Kernel::class)->boot();

        $this->assertNoStateLeaks($app, function (int $round): array {
            $server = ['REMOTE_ADDR' => '127.0.0.1'];

            return [
                Visit::as('visitor', new Request('GET', '/', server: $server),
                    fn (Response $r) => $this->assertSame(200, $r->getStatusCode())),
                Visit::as('visitor', new Request('GET', '/missing-' . $round, server: $server),
                    fn (Response $r) => $this->assertSame(404, $r->getStatusCode())),
                Visit::as('someone-else', new Request('GET', '/', server: $server),
                    fn (Response $r) => $this->assertStringContainsString('is ready.', $r->getBody())),
            ];
        });
    }
}
