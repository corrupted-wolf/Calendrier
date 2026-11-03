<?php

namespace App\Providers;

use App\Models\Utilisateur;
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
            'gerer-comptes',
            static fn (Utilisateur $utilisateur): bool => $utilisateur->role === 'administrateur'
        );
        Gate::define(
            'gerer-evenements',
            static fn (Utilisateur $utilisateur): bool => in_array($utilisateur->role, ['employe', 'administrateur'], true)
        );
    }
}
