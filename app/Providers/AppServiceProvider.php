<?php

namespace App\Providers;

use App\Models\Utilisateur;
use Illuminate\Support\Facades\Gate;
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
        // Render termine TLS en amont; Laravel doit tout de même générer des liens HTTPS.
        if ($this->app->environment('production') && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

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
