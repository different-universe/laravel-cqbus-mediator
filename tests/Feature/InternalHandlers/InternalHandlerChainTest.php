<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers;

use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorContract;
use DifferentUniverse\CqbusMediator\DataProviders\DataProvider;
use DifferentUniverse\CqbusMediator\DataProviders\DataProviderFactory;
use DifferentUniverse\CqbusMediator\Exceptions\HandlerNotFoundException;
use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Tests\Concerns\AssertsExceptionMessages;
use DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Messages\DispatchInvoice;
use DifferentUniverse\CqbusMediator\Tests\TestCase;
use RuntimeException;

final class InternalHandlerChainTest extends TestCase
{
    use AssertsExceptionMessages;

    protected function tearDown(): void
    {
        MediatorConfig::flushCachedPipelines();

        parent::tearDown();
    }

    public function test_single_internal_handler_is_executed_after_main_handler(): void
    {
        // A single output channel should invoke the matching internal handler and return its transformed result.
        $this->configureMediatorForDiscovery();

        $result = $this->app->make(MediatorContract::class)->sendToChannel('internal.single', [
            'trace' => [],
        ]);

        self::assertSame([
            'handler:single-start',
            'internal:single-finish',
        ], $result['trace']);
    }

    public function test_multiple_internal_handlers_are_executed_in_sequence(): void
    {
        // Chained output channels should run each internal handler in order until the chain terminates.
        $this->configureMediatorForDiscovery();

        $result = $this->app->make(MediatorContract::class)->send(
            new DispatchInvoice('INV-200'),
        );

        self::assertSame([
            'handler:dispatch-invoice',
            'internal:audit-log',
            'internal:publish-event',
        ], $result['trace']);
    }

    public function test_chain_stops_when_output_channel_becomes_empty(): void
    {
        // Once an internal handler resolves to an empty output channel, the mediator must stop the chain.
        $this->configureMediatorForDiscovery();

        $result = $this->app->make(MediatorContract::class)->sendToChannel('internal.stop', [
            'trace' => [],
        ]);

        self::assertSame([
            'handler:stop-start',
            'internal:stop-here',
        ], $result['trace']);
    }

    public function test_circular_output_channels_throw_runtime_exception(): void
    {
        // Circular output channels should be detected before the mediator enters an endless loop.
        $this->configureMediatorForDiscovery();

        $this->assertExceptionMessageContainsParts(
            RuntimeException::class,
            fn (): mixed => $this->app->make(MediatorContract::class)->sendToChannel('internal.cycle', [
                'trace' => [],
            ]),
            ['Circular output channel detected', 'cycle.first'],
        );
    }

    public function test_missing_internal_handler_during_dispatch_throws_not_found_exception(): void
    {
        // Missing output channels should fail through the same dispatch path that executes internal handler chains.
        $this->configureMediatorForDiscovery();

        $this->assertExceptionMessageContainsParts(
            HandlerNotFoundException::class,
            fn (): mixed => $this->app->make(MediatorContract::class)->sendToChannel('internal.missing', [
                'trace' => [],
            ]),
            ['missing.internal'],
        );
    }

    private function configureMediatorForDiscovery(): void
    {
        MediatorConfig::flushCachedPipelines();

        $path = \dirname(__DIR__, 2) . '/Feature/InternalHandlers/Fixtures/Discovery';

        $this->app['config']->set('mediator.discovery_paths', [$path]);
        $this->app['config']->set('mediator.global_pipelines', []);
        $this->app['config']->set('mediator.command_pipelines', []);
        $this->app['config']->set('mediator.query_pipelines', []);

        $this->app->instance(DataProvider::class, DataProviderFactory::getDataProviderFromDiscovery([$path]));
        $this->app->forgetInstance(MediatorContract::class);
    }
}
