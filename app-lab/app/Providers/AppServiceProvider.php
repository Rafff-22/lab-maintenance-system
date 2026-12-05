<?php

namespace App\Providers;

use App\Models\Role;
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
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define(
            'manage-master-data',
            fn (User $user): bool => $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]),
        );

        Gate::define(
            'manage-sla',
            fn (User $user): bool => $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]),
        );
    }
}
