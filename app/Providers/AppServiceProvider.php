<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
     * The OIDC groups (comma-separated in config) mapped to the given role.
     *
     * @return list<string>
     */
    private static function groupsFor(string $role): array
    {
        $groups = config('auth.groups.'.$role);

        return array_values(array_filter(array_map(trim(...), explode(',', is_string($groups) ? $groups : ''))));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin', fn (User $user): bool => $user->inAnyGroup(self::groupsFor('admin')));

        Gate::define('editor', fn (User $user): bool => $user->inAnyGroup([
            ...self::groupsFor('admin'),
            ...self::groupsFor('editor'),
        ]));

        Gate::define('student', fn (User $user): bool => $user->inAnyGroup([
            ...self::groupsFor('admin'),
            ...self::groupsFor('editor'),
            ...self::groupsFor('student'),
        ]));
    }
}
