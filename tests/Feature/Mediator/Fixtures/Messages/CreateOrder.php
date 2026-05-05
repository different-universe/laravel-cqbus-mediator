<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Messages;

final readonly class CreateOrder
{
    public function __construct(
        public string $orderNumber,
    ) {
    }
}
