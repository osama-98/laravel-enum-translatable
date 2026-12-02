<?php

namespace Osama\LaravelEnums;

use Illuminate\Support\ServiceProvider;
use Osama\LaravelEnums\Commands\MakeEnumCommand;

class LaravelEnumTranslatableServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/laravel-enums.php', 'laravel-enums');

        // Resolve the configured namespace resolver once per application instance
        // instead of rebuilding it on every trans() / getTransKey() call.
        $this->app->singleton('laravel-enums.namespace_resolver', function ($app) {
            return $app->make($app['config']->get('laravel-enums.namespace_resolver'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/laravel-enums.php' => config_path('laravel-enums.php'),
        ], 'laravel-enums-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeEnumCommand::class,
            ]);
        }
    }
}
