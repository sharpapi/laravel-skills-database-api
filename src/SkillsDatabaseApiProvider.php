<?php

declare(strict_types=1);

namespace SharpAPI\SkillsDatabaseApi;

use Illuminate\Support\ServiceProvider;

/**
 * @api
 */
class SkillsDatabaseApiProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/sharpapi-skills-database-api.php' => config_path('sharpapi-skills-database-api.php'),
            ], 'sharpapi-skills-database-api');
        }
    }

    /**
     * Register the application services.
     */
    public function register(): void
    {
        // Merge the package configuration with the app configuration.
        $this->mergeConfigFrom(
            __DIR__.'/../config/sharpapi-skills-database-api.php', 'sharpapi-skills-database-api'
        );
    }
}