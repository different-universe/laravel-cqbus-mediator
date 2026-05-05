<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Mediator;

use DifferentUniverse\CqbusMediator\Contracts\Mediator as MediatorContract;
use DifferentUniverse\CqbusMediator\DataProviders\CacheDataProvider;
use DifferentUniverse\CqbusMediator\DataProviders\DataProvider;
use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Handlers\CreateOrderHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Handlers\InspectPayloadHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Handlers\NullPayloadHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Messages\CreateOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Services\OrderRecorder;
use DifferentUniverse\CqbusMediator\Tests\TestCase;

final class MediatorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->singleton(OrderRecorder::class);
    }

    public function test_send_to_channels_message_by_class_name(): void
    {
        // send(object) should resolve the handler by the message FQCN and return the handler result.
        $this->swapDataProvider(new CacheDataProvider(
            channelHandlerMap: [CreateOrder::class => CreateOrderHandler::class],
            handlers: [
                CreateOrderHandler::class => [
                    'pipelines' => [],
                    'output_channel' => '',
                ],
            ],
            internalHandlers: [],
        ));

        $result = $this->app->make(MediatorContract::class)->send(
            new CreateOrder('ORD-100'),
        );

        self::assertSame('created:ORD-100', $result);
    }

    public function test_send_to_channels_uses_string_input_channel_name_and_passes_payload_to_handler(): void
    {
        // sendToChannel() should route by the provided string key and pass the payload through unchanged.
        $this->swapDataProvider(new CacheDataProvider(
            channelHandlerMap: ['orders.inspect' => InspectPayloadHandler::class],
            handlers: [
                InspectPayloadHandler::class => [
                    'pipelines' => [],
                    'output_channel' => '',
                ],
            ],
            internalHandlers: [],
        ));

        $result = $this->app->make(MediatorContract::class)->sendToChannel('orders.inspect', [
            'order_id' => 'ORD-200',
            'status' => 'pending',
        ]);

        self::assertSame([
            'payload' => [
                'order_id' => 'ORD-200',
                'status' => 'pending',
            ],
        ], $result);
    }

    public function test_handler_without_pipelines_is_executed_successfully(): void
    {
        // A handler with no pipelines should still be executed through the direct mediator happy path.
        $this->swapDataProvider(new CacheDataProvider(
            channelHandlerMap: ['orders.nullable' => NullPayloadHandler::class],
            handlers: [
                NullPayloadHandler::class => [
                    'pipelines' => [],
                    'output_channel' => '',
                ],
            ],
            internalHandlers: [],
        ));

        $result = $this->app->make(MediatorContract::class)->sendToChannel('orders.nullable');

        self::assertSame('null-payload', $result);
    }

    public function test_handler_is_resolved_through_the_container(): void
    {
        // Handlers should be instantiated via the container, including their constructor dependencies.
        $this->swapDataProvider(new CacheDataProvider(
            channelHandlerMap: [CreateOrder::class => CreateOrderHandler::class],
            handlers: [
                CreateOrderHandler::class => [
                    'pipelines' => [],
                    'output_channel' => '',
                ],
            ],
            internalHandlers: [],
        ));

        $recorder = $this->app->make(OrderRecorder::class);
        self::assertSame([], $recorder->recordedOrderNumbers);

        $this->app->make(MediatorContract::class)->send(new CreateOrder('ORD-300'));

        self::assertSame(['ORD-300'], $recorder->recordedOrderNumbers);
    }

    private function swapDataProvider(DataProvider $provider): void
    {
        $this->app->instance(DataProvider::class, $provider);
        $this->app->forgetInstance(MediatorContract::class);
    }
}
