<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines;

use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorContract;
use DifferentUniverse\CqbusMediator\DataProviders\DataProvider;
use DifferentUniverse\CqbusMediator\DataProviders\DataProviderFactory;
use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Messages\LookupOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Messages\PlaceOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\CommandTracePipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\GlobalTracePipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines\QueryTracePipeline;
use DifferentUniverse\CqbusMediator\Tests\TestCase;

final class PipelineExecutionTest extends TestCase
{
    protected function tearDown(): void
    {
        MediatorConfig::flushCachedPipelines();

        parent::tearDown();
    }

    public function test_local_pipeline_attributes_are_executed_in_declared_order(): void
    {
        // Local pipeline attributes should wrap the handler in the order produced by discovery.
        $this->configureMediatorForDiscovery(
            global: [],
            command: [],
            query: [],
        );

        $result = $this->app->make(MediatorContract::class)->send(
            new PlaceOrder('ORD-LOCAL'),
        );

        self::assertSame([
            'before:local-first',
            'before:local-second',
            'handler:place-order',
            'after:local-second',
            'after:local-first',
        ], $result['trace']);
    }

    public function test_global_and_command_pipelines_are_applied_to_command_handlers(): void
    {
        // Command handlers should receive both global and command-specific pipelines before local ones.
        $this->configureMediatorForDiscovery(
            global: [GlobalTracePipeline::class],
            command: [CommandTracePipeline::class],
            query: [QueryTracePipeline::class],
        );

        $result = $this->app->make(MediatorContract::class)->send(
            new PlaceOrder('ORD-GLOBAL'),
        );

        self::assertSame([
            'before:global',
            'before:command',
            'before:local-first',
            'before:local-second',
            'handler:place-order',
            'after:local-second',
            'after:local-first',
            'after:command',
            'after:global',
        ], $result['trace']);
    }

    public function test_global_and_query_pipelines_are_applied_to_query_handlers(): void
    {
        // Query handlers should use global and query-specific pipelines, but not command-specific ones.
        $this->configureMediatorForDiscovery(
            global: [GlobalTracePipeline::class],
            command: [CommandTracePipeline::class],
            query: [QueryTracePipeline::class],
        );

        $result = $this->app->make(MediatorContract::class)->send(
            new LookupOrder('ORD-QUERY'),
        );

        self::assertSame([
            'before:global',
            'before:query',
            'handler:lookup-order',
            'after:query',
            'after:global',
        ], $result['trace']);
    }

    public function test_without_global_pipeline_excludes_only_selected_global_pipeline(): void
    {
        // WithoutGlobalPipeline should remove only the specified global pipeline and keep command-specific ones.
        $this->configureMediatorForDiscovery(
            global: [GlobalTracePipeline::class],
            command: [CommandTracePipeline::class],
            query: [],
        );

        $result = $this->app->make(MediatorContract::class)->sendToChannel('orders.without-one', [
            'trace' => [],
        ]);

        self::assertSame([
            'before:command',
            'before:local-without-one',
            'handler:without-one',
            'after:local-without-one',
            'after:command',
        ], $result['trace']);
    }

    public function test_without_all_global_pipelines_keeps_only_local_pipelines(): void
    {
        // WithoutAllGlobalPipelines should strip every configured global/query pipeline from the handler chain.
        $this->configureMediatorForDiscovery(
            global: [GlobalTracePipeline::class],
            command: [CommandTracePipeline::class],
            query: [QueryTracePipeline::class],
        );

        $result = $this->app->make(MediatorContract::class)->sendToChannel('orders.without-all', [
            'trace' => [],
        ]);

        self::assertSame([
            'before:local-only',
            'handler:without-all',
            'after:local-only',
        ], $result['trace']);
    }

    public function test_pipeline_parameters_are_passed_to_pipeline_handle_method(): void
    {
        // Parameterized pipeline strings should preserve their arguments and inject them into the pipeline handle method.
        $this->configureMediatorForDiscovery(
            global: [],
            command: [],
            query: [],
        );

        $result = $this->app->make(MediatorContract::class)->sendToChannel('orders.parameterized', [
            'trace' => [],
        ]);

        self::assertSame([
            'before:channel:slack',
            'handler:parameterized',
            'after:channel:slack',
        ], $result['trace']);
    }

    /**
     * @param list<class-string|string> $global
     * @param list<class-string|string> $command
     * @param list<class-string|string> $query
     */
    private function configureMediatorForDiscovery(array $global, array $command, array $query): void
    {
        MediatorConfig::flushCachedPipelines();

        $this->app['config']->set('mediator.discovery_paths', [
            \dirname(__DIR__, 2) . '/Feature/Pipelines/Fixtures/Discovery',
        ]);
        $this->app['config']->set('mediator.global_pipelines', $global);
        $this->app['config']->set('mediator.command_pipelines', $command);
        $this->app['config']->set('mediator.query_pipelines', $query);

        $this->app->instance(DataProvider::class, DataProviderFactory::getDataProviderFromDiscovery([
            \dirname(__DIR__, 2) . '/Feature/Pipelines/Fixtures/Discovery',
        ]));
        $this->app->forgetInstance(MediatorContract::class);
    }
}
