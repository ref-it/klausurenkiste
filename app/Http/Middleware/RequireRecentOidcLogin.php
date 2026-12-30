<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Groups are only read at login. Sending the user through the OIDC provider
 * again from time to time makes revoked groups take effect; with an active
 * SSO session this happens without any interaction.
 */
class RequireRecentOidcLogin
{
    public const string SESSION_KEY = 'oidc_authenticated_at';

    public function handle(Request $request, Closure $next): Response
    {
        $maxAge = config()->integer('auth.oidc_max_age') * 60;

        if ($maxAge <= 0 || ! Auth::check()) {
            return $next($request);
        }

        $authenticatedAt = $request->session()->get(self::SESSION_KEY);

        if (! is_int($authenticatedAt)) {
            // Session from before this middleware existed
            $request->session()->put(self::SESSION_KEY, $authenticatedAt = now()->getTimestamp());
        }

        $age = now()->getTimestamp() - $authenticatedAt;

        if ($age <= $maxAge) {
            return $next($request);
        }

        if ($request->isMethod('GET')) {
            return in_array('auth', $request->route()?->gatherMiddleware() ?? [], true)
                ? $this->redirectToLogin($request)
                : $next($request);
        }

        // Do not interrupt someone filling in a form right away. After the
        // grace period, 419 makes Livewire offer to reload the page.
        abort_if($age > 2 * $maxAge && ! $request->routeIs('logout', 'backchannel-logout'), 419);

        return $next($request);
    }

    private function redirectToLogin(Request $request): Response
    {
        $redirect = redirect()->guest(route('login'));

        if (! $request->hasHeader('X-Livewire-Navigate')) {
            return $redirect;
        }

        // wire:navigate uses fetch(), which cannot follow a redirect to the
        // provider's origin, so let the browser do a full page load.
        return response('<!DOCTYPE html><html><head><title></title></head><body><script>window.location.replace('
            .json_encode(route('login'), JSON_HEX_TAG | JSON_THROW_ON_ERROR)
            .')</script></body></html>');
    }
}
