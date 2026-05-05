<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Messages;

final readonly class DispatchInvoice
{
    public function __construct(
        public string $invoiceNumber,
    ) {
    }
}
