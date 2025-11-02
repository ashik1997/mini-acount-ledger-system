<?php

namespace App\Providers;

use App\Services\LedgerService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the LedgerService into the container as a singleton
        $this->app->singleton(LedgerService::class, function ($app) {
            return new LedgerService();
        });

        // Register the custom facade accessor name
        $this->app->bind('ledger', function ($app) {
            return $app->make(LedgerService::class);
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
