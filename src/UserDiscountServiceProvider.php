<?php
<?php

namespace Vendor\UserDiscounts;

use Illuminate\Support\ServiceProvider;
use Vendor\UserDiscounts\Services\DiscountService;

class UserDiscountServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/config/discounts.php' => config_path('discounts.php'),
        ], 'config');

        // Publish migrations
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

            $this->publishes([
                __DIR__ . '/../database/migrations/' => database_path('migrations'),
            ], 'migrations');
        }
    }

    /**
     * Register any package services.
     */
    public function register(): void
    {
        // Merge default config
        $this->mergeConfigFrom(
            __DIR__ . '/config/discounts.php',
            'discounts'
        );

        // Bind DiscountService into the container
        $this->app->singleton(DiscountService::class, function ($app) {
            return new DiscountService();
        });
    }
}
