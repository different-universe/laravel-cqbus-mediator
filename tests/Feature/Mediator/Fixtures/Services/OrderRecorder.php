<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Mediator\Fixtures\Services;

final class OrderRecorder
{
    /**
     * @var list<string>
     */
    public array $recordedOrderNumbers = [];

    public function record(string $orderNumber): void
    {
        $this->recordedOrderNumbers[] = $orderNumber;
    }
}
