<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Messages;

final class LookupOrder
{
    /**
     * @var list<string>
     */
    public array $trace = [];

    public function __construct(
        public string $orderNumber,
    ) {
    }
}
