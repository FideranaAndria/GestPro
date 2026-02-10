<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Livraison;
use App\Observers\LivraisonObserver;
use App\Observers\ProformaDetailObserver;
use App\Http\Middleware\SimpleAuth;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Enregistrer explicitement le middleware
        $this->app->singleton(SimpleAuth::class, function ($app) {
            return new SimpleAuth();
        });
        
        // Alias pour le binding 'simple.auth'
        $this->app->alias(SimpleAuth::class, 'simple.auth');
    }

    public function boot()
    {
        // Livraison::observe(LivraisonObserver::class);
        // ProformaDetail::observe(ProformaDetailObserver::class);
    }
}