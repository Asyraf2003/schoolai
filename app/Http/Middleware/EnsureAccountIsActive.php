<?php

namespace App\Http\Middleware;

use App\Services\ActiveSessionManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureAccountIsActive
{
    public function __construct(
        private readonly ActiveSessionManager $sessionManager,
    ) {}

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (! $user || $user->isActive()) {
            return $next($request);
        }

        $route = match (true) {
            $user->isGuru() => 'guru.login',
            $user->isMurid() => 'murid.login',
            default => 'login',
        };
        $errorKey = $user->isMurid()
            ? 'credentials'
            : 'email';

        $this->sessionManager->logout($request);

        return redirect()
            ->route($route)
            ->withErrors([
                $errorKey => __(
                    'app.auth.errors.access_unavailable'
                ),
            ]);
    }
}
