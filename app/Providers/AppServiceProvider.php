<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Auth\KlausurenkisteOidcProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Manager\SocialiteWasCalled;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(function (SocialiteWasCalled $event) {
            $event->extendSocialite('oidc', KlausurenkisteOidcProvider::class);
        });

        Gate::define('admin', fn (User $user) => in_array(env('GROUP_ADMIN', 'admin'), json_decode($user->groups)));

        Gate::define('editor', fn (User $user) => in_array(env('GROUP_ADMIN', 'admin'), json_decode($user->groups)) ||
        count(array_intersect(explode(',', env('GROUP_EDITOR')), json_decode($user->groups))) > 0);

        Gate::define('student', fn (User $user) => in_array(env('GROUP_ADMIN', 'admin'), json_decode($user->groups)) ||
        count(array_intersect(explode(',', env('GROUP_EDITOR')), json_decode($user->groups))) > 0 ||
        count(array_intersect(explode(',', env('GROUP_STUDENT')), json_decode($user->groups))) > 0);
    }
}
