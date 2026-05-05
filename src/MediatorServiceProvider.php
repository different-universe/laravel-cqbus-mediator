<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator;

use DifferentUniverse\CqbusMediator\Console\CacheCommand;
use DifferentUniverse\CqbusMediator\Console\ClearCommand;
use DifferentUniverse\CqbusMediator\Console\MakeCommandHandler;
use DifferentUniverse\CqbusMediator\Console\MakeInternalHandler;
use DifferentUniverse\CqbusMediator\Console\MakeQueryHandler;
use DifferentUniverse\CqbusMediator\Contracts\ContainerResolver as ContainerResolverInterface;
use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorInterface;
use DifferentUniverse\CqbusMediator\DataProviders\DataProvider;
use DifferentUniverse\CqbusMediator\DataProviders\DataProviderFactory;
use Illuminate\Support\ServiceProvider;

class MediatorServiceProvider extends ServiceProvider
{
    /**
     * Register mediator service.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/mediator.php', 'mediator');

        $this->app->singleton(ContainerResolverInterface::class, static fn (): ContainerResolverInterface => new ContainerResolver());

        $this->app->singleton(DataProvider::class, static fn (): DataProvider => DataProviderFactory::getDataProvider());

        $this->app->singleton(MediatorInterface::class, Mediator::class);
    }

    /**
     * Bootstrap mediator service.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/mediator.php' => $this->app->configPath('mediator.php'),
            ], 'mediator-config');

            $this->publishes([
                __DIR__ . '/../stubs' => $this->app->basePath('stubs'),
            ], 'mediator-stubs');

            $this->commands([
                CacheCommand::class,
                ClearCommand::class,
                MakeCommandHandler::class,
                MakeQueryHandler::class,
                MakeInternalHandler::class,
            ]);

            $this->optimizes(
                optimize: CacheCommand::class,
                clear: ClearCommand::class,
            );
        }
    }
}
