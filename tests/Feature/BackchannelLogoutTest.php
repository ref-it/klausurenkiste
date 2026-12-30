<?php

declare(strict_types=1);

use App\Models\OidcSession;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use SocialiteProviders\Manager\OAuth2\User as OidcUser;
use SocialiteProviders\OpenIDConnect\Provider;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

/** @return array{private: string, public: string} */
function rsaKeyPair(): array
{
    $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
    throw_if($key === false, RuntimeException::class, 'Could not create key');
    openssl_pkey_export($key, $private);
    $details = openssl_pkey_get_details($key);

    return ['private' => $private, 'public' => $details['key'] ?? ''];
}

/** @param array<string, mixed> $claims */
function logoutToken(string $privateKey, array $claims): string
{
    return JWT::encode([
        'iss' => 'https://idp.example',
        'aud' => 'client',
        'iat' => time(),
        'exp' => time() + 60,
        'jti' => uniqid('', true),
        'events' => ['http://schemas.openid.net/event/backchannel-logout' => (object) []],
        ...$claims,
    ], $privateKey, 'RS256');
}

function storeSession(string $id, string $sub, string $sid): void
{
    $user = User::where('oidc_sub', $sub)->first() ?? User::create([
        'name' => $sub, 'email' => $sub.'@example.com', 'username' => $sub, 'firstname' => $sub, 'lastname' => $sub,
        'oidc_sub' => $sub, 'groups' => '[]',
    ]);
    DB::table('sessions')->insert(['id' => $id, 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);
    OidcSession::create(['user_id' => $user->id, 'sub' => $sub, 'sid' => $sid, 'session_id' => $id]);
}

/** @return list<mixed> */
function sessionIds(): array
{
    return array_values(DB::table('sessions')->orderBy('id')->pluck('id')->all());
}

beforeEach(function (): void {
    $keys = rsaKeyPair();
    config([
        'session.driver' => 'database',
        'tests.private_key' => $keys['private'],
        'services.openidconnect' => [
            'base_url' => 'https://idp.example',
            'issuer' => 'https://idp.example',
            'client_id' => 'client',
            'client_secret' => 'secret',
            'redirect' => 'https://app.example/auth/callback',
            'jwt_public_key' => $keys['public'],
            'jwt_algorithm' => 'RS256',
        ],
    ]);
    storeSession('laptop', 'alice', 'sid-1');
    storeSession('phone', 'alice', 'sid-2');
    storeSession('other', 'bob', 'sid-3');
});

it('ends the sessions named by the logout token', function (array $claims, array $remaining): void {
    post('/auth/backchannel-logout', ['logout_token' => logoutToken(config()->string('tests.private_key'), $claims)])->assertOk();

    expect(array_values(array_intersect(sessionIds(), ['laptop', 'other', 'phone'])))->toBe($remaining)
        ->and(OidcSession::count())->toBe(count($remaining));
})->with([
    'sid: only this session' => [['sub' => 'alice', 'sid' => 'sid-1'], ['other', 'phone']],
    'sub: all sessions of the user' => [['sub' => 'alice'], ['other']],
]);

it('rejects invalid logout tokens', function (Closure $token): void {
    post('/auth/backchannel-logout', ['logout_token' => $token()])->assertBadRequest();

    expect(OidcSession::count())->toBe(3);
})->with([
    'missing' => [fn (): string => ''],
    'foreign signature' => [fn (): string => logoutToken(rsaKeyPair()['private'], ['sub' => 'alice'])],
    'other client' => [fn (): string => logoutToken(config()->string('tests.private_key'), ['sub' => 'alice', 'aud' => 'x'])],
    'expired' => [fn (): string => logoutToken(config()->string('tests.private_key'), ['sub' => 'alice', 'iat' => time() - 900, 'exp' => time() - 600])],
]);

it('ends a session created by a login', function (): void {
    $user = (new OidcUser)->setRaw(['sub' => 'carol', 'sid' => 'sid-4', 'preferred_username' => 'carol', 'given_name' => 'C', 'family_name' => 'C'])
        ->map(['name' => 'Carol', 'email' => 'carol@example.com']);
    $user->token = 't';
    $user->refreshToken = 't';
    $user->accessTokenResponseBody = ['id_token' => 'id'];
    $real = Socialite::driver('openidconnect');
    $login = Mockery::mock(Provider::class);
    $login->shouldReceive('user')->andReturn($user);
    Socialite::shouldReceive('driver')->andReturn($login, $real);

    get('/auth/callback')->assertRedirect();
    $sessionId = OidcSession::where('sid', 'sid-4')->firstOrFail()->session_id;
    expect(sessionIds())->toContain($sessionId);

    post('/auth/backchannel-logout', ['logout_token' => logoutToken(config()->string('tests.private_key'), ['sub' => 'carol', 'sid' => 'sid-4'])])->assertOk();

    expect(sessionIds())->not->toContain($sessionId);
});
