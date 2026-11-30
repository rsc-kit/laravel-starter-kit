<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Session\Middleware\AuthenticateSession;

/**
 * `auth`, and a session that ends when the password it began under does.
 *
 * Laravel's AuthenticateSession keeps the password's hash in the session and
 * signs out a session whose user has another now - so changing or resetting a
 * password ends every other browser's session, and whoever had one is asked
 * to sign in again. It is run here rather than named beside every `auth`,
 * where the one place it was left out would be the one that mattered.
 */
class Authenticate extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        $this->authenticate($request, $guards);

        return app(AuthenticateSession::class)->handle($request, $next);
    }
}
