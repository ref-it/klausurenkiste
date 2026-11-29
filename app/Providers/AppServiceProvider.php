<?php

declare(strict_types=1);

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
    private function groupsFor(string $role): array
    {
        $groups = config('auth.groups.'.$role);

        return array_values(array_filter(array_map(trim(...), explode(',', is_string($groups) ? $groups : ''))));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin', fn (User $user): bool => $user->inAnyGroup($this->groupsFor('admin')));

        Gate::define('editor', fn (User $user): bool => $user->inAnyGroup([
            ...$this->groupsFor('admin'),
            ...$this->groupsFor('editor'),
        ]));

        Gate::define('student', fn (User $user): bool => $user->inAnyGroup([
            ...$this->groupsFor('admin'),
            ...$this->groupsFor('editor'),
            ...$this->groupsFor('student'),
        ]));
    }
}
