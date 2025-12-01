<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ExpertSystemService;
use App\Services\FuzzyLogicService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register our services
        $this->app->singleton(ExpertSystemService::class, function ($app) {
            return new ExpertSystemService();
        });

        $this->app->singleton(FuzzyLogicService::class, function ($app) {
            return new FuzzyLogicService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
