<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('admin', fn (User $user) => $user->role === User::ROLE_ADMIN);

        Gate::define('manage-users', fn (User $user) => $user->role === User::ROLE_ADMIN);

        Gate::define('manage-cases', function (User $user): bool {
            return $user->hasRole([User::ROLE_ADMIN, User::ROLE_INSPECTOR, User::ROLE_ANALYST]);
        });

        Gate::define('manage-inspections', function (User $user): bool {
            return $user->hasRole([User::ROLE_ADMIN, User::ROLE_INSPECTOR, User::ROLE_ANALYST]);
        });

        Gate::define('manage-documents', function (User $user): bool {
            return $user->hasRole([
                User::ROLE_ADMIN,
                User::ROLE_INSPECTOR,
                User::ROLE_ANALYST,
                User::ROLE_BROKER,
            ]);
        });
    }
}
