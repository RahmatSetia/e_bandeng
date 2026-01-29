<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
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
        URL::forceScheme('https');

        // Custom Blade directives for role checking
        Blade::if('role', function (string $role) {
            return auth()->check() && auth()->user()->hasRole($role);
        });

        Blade::if('anyrole', function (array $roles) {
            return auth()->check() && auth()->user()->hasAnyRole($roles);
        });

        Blade::if('user', function () {
            return auth()->check() && auth()->user()->isUser();
        });

        Blade::if('admin', function () {
            return auth()->check() && auth()->user()->isAdminOrAbove();
        });

        Blade::if('superadmin', function () {
            return auth()->check() && auth()->user()->isSuperAdmin();
        });
    }
}
