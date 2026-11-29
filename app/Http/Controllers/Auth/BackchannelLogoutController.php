<?php

namespace App\Http\Controllers\Auth;

use App\Models\OidcSession;
use App\Services\Auth\Oidc;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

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

        if (! is_string($logoutToken) || $logoutToken === '') {
            return response('logout_token is missing', 400);
        }

        try {
            // Verifies signature, iss, aud, iat/exp, events, sub/sid, no nonce and jti replay
            $claims = Oidc::driver()->verifyLogoutToken($logoutToken);
        } catch (InvalidArgumentException $e) {
            report($e);

            return response('invalid logout_token', 400);
        }

        $sub = $claims['sub'] ?? null;
        $sid = $claims['sid'] ?? null;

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
}
