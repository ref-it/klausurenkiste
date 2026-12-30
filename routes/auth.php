<?php

use App\Http\Controllers\Auth\BackchannelLogoutController;
use App\Http\Middleware\RequireRecentOidcLogin;
use App\Models\OidcSession;
use App\Models\User;
use App\Services\Auth\Oidc;
use App\Support\PreviousUrl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/auth/login', function () {
    // Store the requested URL in the session
    session()->put('intended_url', PreviousUrl::get());

    // Redirect to the OIDC provider for authentication
    return Oidc::driver()->redirect();
})->name('login');

Route::get('/auth/callback', function () {
    // Retrieve the requested URL from the session
    $intendedUrl = session('intended_url');

    // Get user information from the OIDC provider
    $oidcUser = Oidc::driver()->user();

    // The OIDC `sub` claim is the durable, unique identifier for a user.
    // Fall back to matching existing users by their old `username` key once,
    // so accounts created before this field existed keep their history.
    // Usernames can be changed or reassigned, so the email has to match too.
    $user = User::where('oidc_sub', $oidcUser->user['sub'])->first();

    if (! $user && $oidcUser->email && ($oidcUser->user['email_verified'] ?? null) !== false) {
        $user = User::whereNull('oidc_sub')
            ->where('username', $oidcUser->user['preferred_username'])
            ->where('email', $oidcUser->email)
            ->first();
    }

    $attributes = [
        'oidc_sub' => $oidcUser->user['sub'],
        'username' => $oidcUser->user['preferred_username'],
        'name' => $oidcUser->name,
        'firstname' => $oidcUser->user['given_name'] ?? null,
        'lastname' => $oidcUser->user['family_name'] ?? null,
        'email' => $oidcUser->email,
        'avatar' => $oidcUser->user['picture'] ?? null,
        'groups' => json_encode($oidcUser->user['groups'] ?? []),
    ];

    if ($user) {
        $user->update($attributes);
    } else {
        $user = User::create($attributes);
    }

    // The user may already be logged in, see RequireRecentOidcLogin
    OidcSession::where('session_id', session()->getId())->delete();

    // Log the user in
    Auth::login($user);
    session()->regenerate();
    session()->put(RequireRecentOidcLogin::SESSION_KEY, now()->getTimestamp());

    // Needed as id_token_hint on logout. The access and refresh tokens are not
    // used after the login and therefore not kept.
    session()->put('oidc_id_token', $oidcUser->accessTokenResponseBody['id_token'] ?? null);

    // Remember which OIDC session (sid) authenticated this browser session,
    // so a later back-channel logout_token can invalidate exactly this one.
    OidcSession::create([
        'user_id' => $user->id,
        'sub' => $oidcUser->user['sub'],
        'sid' => $oidcUser->user['sid'] ?? null,
        'session_id' => session()->getId(),
    ]);

    // Redirect to the requested URL
    return redirect()->intended($intendedUrl ?? '/');
})->name('callback');

// POST, so that other sites cannot trigger it (CSRF protection)
Route::post('/auth/logout', function () {
    $idToken = session('oidc_id_token');
    $previousUrl = PreviousUrl::get();

    OidcSession::where('session_id', session()->getId())->delete();

    // Log the user out of the application
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    if (! $idToken) {
        return redirect($previousUrl);
    }

    // Tell the OIDC provider to log out the user and redirect back
    try {
        return Oidc::driver()->logout($idToken, $previousUrl);
    } catch (InvalidArgumentException) {
        // The provider does not advertise an end_session_endpoint
        return redirect($previousUrl);
    }
})->name('logout');

// Server-to-server OIDC Back-Channel Logout 1.0
Route::post('/auth/backchannel-logout', BackchannelLogoutController::class)
    ->name('backchannel-logout');
