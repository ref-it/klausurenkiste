<?php

namespace App\Http\Controllers\Auth;

use App\Models\OidcSession;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * OIDC Back-Channel Logout 1.0 endpoint. The OP POSTs a logout_token here
 * (server-to-server, no browser involved), which we validate and then use
 * to invalidate the matching local session(s).
 *
 * @see https://openid.net/specs/openid-connect-backchannel-1_0.html
 */
class BackchannelLogoutController
{
    public function __invoke(Request $request): Response
    {
        $logoutToken = $request->input('logout_token');

        if (! $logoutToken) {
            return response('logout_token is missing', 400);
        }

        try {
            $claims = $this->validateLogoutToken($logoutToken);
        } catch (Throwable $e) {
            report($e);

            return response('invalid logout_token', 400);
        }

        $sub = $claims->sub ?? null;
        $sid = $claims->sid ?? null;

        $query = OidcSession::query();

        if ($sid) {
            // Spec-preferred: terminate only the one session the OP identified.
            $query->where('sid', $sid);
        } else {
            // No sid means the OP intends to terminate every session of this subject.
            $query->where('sub', $sub);
        }

        $sessions = $query->get();

        if ($sessions->isNotEmpty()) {
            DB::table('sessions')->whereIn('id', $sessions->pluck('session_id'))->delete();
            OidcSession::whereIn('id', $sessions->pluck('id'))->delete();
        }

        return response('', 200);
    }

    /**
     * @throws RuntimeException on any spec violation or signature failure
     */
    protected function validateLogoutToken(string $logoutToken): object
    {
        $config = $this->discover();
        $jwks = $this->jwks($config['jwks_uri']);

        $claims = JWT::decode($logoutToken, JWK::parseKeySet($jwks));

        if (($claims->iss ?? null) !== ($config['issuer'] ?? null)) {
            throw new RuntimeException('logout_token has an unexpected issuer.');
        }

        $audience = (array) ($claims->aud ?? []);
        if (! in_array(config('services.oidc.client_id'), $audience, true)) {
            throw new RuntimeException('logout_token has an unexpected audience.');
        }

        if (isset($claims->nonce)) {
            throw new RuntimeException('logout_token must not contain a nonce claim.');
        }

        $events = (array) ($claims->events ?? []);
        if (! array_key_exists('http://schemas.openid.net/event/backchannel-logout', $events)) {
            throw new RuntimeException('logout_token is missing the backchannel-logout event.');
        }

        if (empty($claims->sub ?? null) && empty($claims->sid ?? null)) {
            throw new RuntimeException('logout_token must contain a sub and/or sid claim.');
        }

        $jti = $claims->jti ?? null;
        if ($jti) {
            $cacheKey = 'oidc_backchannel_logout_jti_'.$jti;

            if (Cache::has($cacheKey)) {
                throw new RuntimeException('logout_token has already been used (replay).');
            }

            Cache::put($cacheKey, true, now()->addMinutes(10));
        }

        return $claims;
    }

    protected function discover(): array
    {
        return Cache::remember(
            'oidc_discovery_'.md5(config('services.oidc.base_url')),
            3600,
            fn () => Http::get(rtrim(config('services.oidc.base_url'), '/').'/.well-known/openid-configuration')
                ->throw()
                ->json()
        );
    }

    protected function jwks(string $jwksUri): array
    {
        return Cache::remember(
            'oidc_jwks_'.md5($jwksUri),
            3600,
            fn () => Http::get($jwksUri)->throw()->json()
        );
    }
}
