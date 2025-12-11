<?php

declare(strict_types=1);

namespace ConduitUI\Commits\Tests;

use ConduitUI\Commits\CommitsServiceProvider;
use ConduitUI\Connector\ConnectorServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            ConnectorServiceProvider::class,
            CommitsServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Setup default configuration values
        config()->set('database.default', 'testing');
    }
}
