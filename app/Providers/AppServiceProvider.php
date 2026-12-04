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
        // Les capacités nommées sont réutilisées par les routes et les vues Blade.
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
