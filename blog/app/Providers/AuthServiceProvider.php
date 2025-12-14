<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Article;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('create-article', function ($user) {
            // Tout utilisateur authentifié peut créer un article
            return true;
        });

        Gate::define('delete-article', function ($user, $article) {
            // Admin peut tout supprimer
            if ($user->is_admin) {
                return true;
            }

            // Auteur → peut supprimer seulement ses propres articles
            return $article->user_id === $user->id;
        });
    }
}
