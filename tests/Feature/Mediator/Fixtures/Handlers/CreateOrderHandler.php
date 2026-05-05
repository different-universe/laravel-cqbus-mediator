<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Handlers;

use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Messages\CreateOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Services\OrderRecorder;

final readonly class CreateOrderHandler
{
    public function __construct(
        private OrderRecorder $recorder,
    ) {
    }

    public function handle(CreateOrder $command): string
    {
        $this->recorder->record($command->orderNumber);

        return 'created:' . $command->orderNumber;
    }
}
