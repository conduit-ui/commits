<?php

declare(strict_types=1);

namespace ConduitUI\Commits;

use ConduitUI\Commits\Services\CommitsService;
use ConduitUI\Connector\GitHub;
use Illuminate\Support\ServiceProvider;

final class CommitsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/commits.php',
            'commits'
        );

        $this->app->singleton(CommitsService::class, function ($app) {
            return new CommitsService(
                github: $app->make(GitHub::class)
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/commits.php' => config_path('commits.php'),
            ], 'commits-config');
        }
    }
}
