<?php

namespace App\Services\Auth;

use SocialiteProviders\OIDC\EmptyEmailException;
use SocialiteProviders\OIDC\InvalidStateException;
use SocialiteProviders\OIDC\Provider as OidcProvider;

class KlausurenkisteOidcProvider extends OidcProvider
{
    public function user()
    {
        if ($this->user) {
            return $this->user;
        }

        if ($this->hasInvalidState()) {
            throw new InvalidStateException('Callback: invalid state.', 401);
        }

        $tokenResponse = $this->getAccessTokenResponse($this->request->input('code'));

        $payload = $this->decodeJWT($tokenResponse['id_token'], $this->request->input('code'));

        if ($this->hasEmptyEmail($payload)) {
            $payload = $this->getUserByToken($tokenResponse['access_token']);
            if (empty($payload['email'] ?? null)) {
                throw new EmptyEmailException('JWT: User has no email.', 401);
            }
        }

        $this->user = $this->mapUserToObject((array) $payload);

        return $this->user->setToken($tokenResponse['access_token'])
            ->setRefreshToken($tokenResponse['refresh_token'] ?? null)
            ->setExpiresIn($tokenResponse['expires_in'])
            ->setAccessTokenResponseBody($tokenResponse);
    }

    public function getEndSessionEndpoint(): ?string
    {
        return $this->getOpenIdConfig()['end_session_endpoint'] ?? null;
    }
}
