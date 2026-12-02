<?php

declare(strict_types=1);

namespace App\Tests;

use Windwalker\Core\Application\ApplicationInterface;
use Windwalker\Core\Runtime\Config;
use Windwalker\Core\Service\ErrorService;
use Windwalker\Core\Testing\AbstractTestApp;
use Windwalker\Core\Testing\Database\TestDatabasesProvider;
use Windwalker\DI\Container;

/**
 * Provides the Earth test application for migration dependency injection.
 * Remove with the app-backed test suite.
 */
final class TestApp extends AbstractTestApp
{
    protected static function getContextProviders(): array
    {
        return [
            static fn() => new TestDatabasesProvider(env('WINDWALKER_TEST_DB_DSN') ?: null),
        ];
    }

    public function bootProvidersBeforeRequest(Container $container): void
    {
        // Luna configures the web error handler during request boot; PHPUnit owns the process handlers.
        $container->share(
            ErrorService::class,
            static fn(Container $container) => new class (
                $container->get(Config::class),
                $container->get(ApplicationInterface::class),
            ) extends ErrorService {
                public function register(bool $restore = true, int $type = E_ALL, bool $shutdown = false): void {}
            }
        );

        parent::bootProvidersBeforeRequest($container);
    }
}
