<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\ProviderAndFacade;

use DifferentUniverse\CqbusMediator\ContainerResolver;
use DifferentUniverse\CqbusMediator\Contracts\ContainerResolver as ContainerResolverContract;
use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorContract;
use DifferentUniverse\CqbusMediator\DataProviders\CacheDataProvider;
use DifferentUniverse\CqbusMediator\DataProviders\DataProvider;
use DifferentUniverse\CqbusMediator\Facades\Mediator as MediatorFacade;
use DifferentUniverse\CqbusMediator\Mediator;
use DifferentUniverse\CqbusMediator\Tests\Feature\ProviderAndFacade\Fixtures\Handlers\FacadeDispatchHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\ProviderAndFacade\Fixtures\Messages\FacadeDispatchMessage;
use DifferentUniverse\CqbusMediator\Tests\TestCase;

final class ProviderAndFacadeTest extends TestCase
{
    public function test_service_provider_registers_expected_bindings(): void
    {
        // The package service provider should register the core mediator services in the container.
        self::assertTrue($this->app->bound(ContainerResolverContract::class));
        self::assertTrue($this->app->bound(DataProvider::class));
        self::assertTrue($this->app->bound(MediatorContract::class));

        self::assertInstanceOf(ContainerResolver::class, $this->app->make(ContainerResolverContract::class));
        self::assertInstanceOf(DataProvider::class, $this->app->make(DataProvider::class));
        self::assertInstanceOf(Mediator::class, $this->app->make(MediatorContract::class));
    }

    public function test_mediator_binding_is_registered_as_singleton(): void
    {
        // The mediator contract should resolve to the same singleton instance across repeated lookups.
        $first = $this->app->make(MediatorContract::class);
        $second = $this->app->make(MediatorContract::class);

        self::assertSame($first, $second);
    }

    public function test_facade_resolves_the_same_mediator_contract_instance(): void
    {
        // The facade accessor should point at the mediator contract registered by the service provider.
        self::assertSame(
            $this->app->make(MediatorContract::class),
            MediatorFacade::getFacadeRoot(),
        );
    }

    public function test_facade_can_dispatch_messages_through_the_registered_mediator(): void
    {
        // The facade should proxy send() calls to the same mediator instance resolved from the container.
        $this->swapDataProvider(new CacheDataProvider(
            channelHandlerMap: [FacadeDispatchMessage::class => FacadeDispatchHandler::class],
            handlers: [
                FacadeDispatchHandler::class => [
                    'pipelines' => [],
                    'output_channel' => '',
                ],
            ],
            internalHandlers: [],
        ));

        $result = MediatorFacade::send(new FacadeDispatchMessage('FAC-100'));

        self::assertSame('facade:FAC-100', $result);
    }

    public function test_facade_can_dispatch_by_string_input_channel(): void
    {
        // The facade should also proxy sendWithRouting() calls using the configured input channel.
        $this->swapDataProvider(new CacheDataProvider(
            channelHandlerMap: ['facade.route' => FacadeDispatchHandler::class],
            handlers: [
                FacadeDispatchHandler::class => [
                    'pipelines' => [],
                    'output_channel' => '',
                ],
            ],
            internalHandlers: [],
        ));

        $result = MediatorFacade::sendToChannel('facade.route', ['number' => 'FAC-200']);

        self::assertSame([
            'facade' => [
                'number' => 'FAC-200',
            ],
        ], $result);
    }

    private function swapDataProvider(DataProvider $provider): void
    {
        $this->app->instance(DataProvider::class, $provider);
        $this->app->forgetInstance(MediatorContract::class);
        MediatorFacade::clearResolvedInstance(MediatorContract::class);
    }
}
