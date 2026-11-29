<?php

namespace App\Services\Auth;

use Laravel\Socialite\Facades\Socialite;
use LogicException;
use SocialiteProviders\Manager\OAuth2\User;
use SocialiteProviders\OIDC\EmptyEmailException;
use SocialiteProviders\OIDC\InvalidStateException;
use SocialiteProviders\OIDC\Provider as OidcProvider;

class KlausurenkisteOidcProvider extends OidcProvider
{
    /**
     * Resolve the configured "oidc" Socialite driver.
     */
    public static function resolve(): self
    {
        $provider = Socialite::driver('oidc');

        if (! $provider instanceof self) {
            throw new LogicException('Socialite driver "oidc" must be an instance of '.self::class);
        }

        return $provider;
    }

    public function user(): User
    {
        if ($this->user) {
            return $this->user;
        }

        throw_if($this->hasInvalidState(), InvalidStateException::class, 'Callback: invalid state.', 401);

        $tokenResponse = $this->getAccessTokenResponse($this->request->input('code'));

        $payload = $this->decodeJWT($tokenResponse['id_token'], $this->request->input('code'));

        if ($this->hasEmptyEmail($payload)) {
            $payload = $this->getUserByToken($tokenResponse['access_token']);
            throw_if(empty($payload['email'] ?? null), EmptyEmailException::class, 'JWT: User has no email.', 401);
        }

        $user = $this->mapUserToObject((array) $payload);
        if (! $user instanceof User) {
            throw new LogicException('OIDC user must be an instance of '.User::class);
        }
        $this->user = $user;

        $user->setAccessTokenResponseBody($tokenResponse);

        return $user->setToken($tokenResponse['access_token'])
            ->setRefreshToken($tokenResponse['refresh_token'] ?? null)
            ->setExpiresIn($tokenResponse['expires_in']);
    }

    public function getEndSessionEndpoint(): ?string
    {
        return $this->getOpenIdConfig()['end_session_endpoint'] ?? null;
    }
}
