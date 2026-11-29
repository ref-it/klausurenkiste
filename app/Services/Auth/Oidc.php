<?php

declare(strict_types=1);

namespace App\Services\Auth;

use Laravel\Socialite\Facades\Socialite;
use LogicException;
use SocialiteProviders\OpenIDConnect\Provider;

class Oidc
{
    /**
     * The configured OpenID Connect Socialite driver.
     */
    public static function driver(): Provider
    {
        $provider = Socialite::driver('openidconnect');

        throw_unless($provider instanceof Provider, LogicException::class, 'Socialite driver "openidconnect" must be an instance of '.Provider::class);

        return $provider;
    }
}
