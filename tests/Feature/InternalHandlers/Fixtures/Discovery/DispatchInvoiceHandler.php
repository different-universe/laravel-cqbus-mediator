<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Discovery;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\InternalHandlers\Fixtures\Messages\DispatchInvoice;

#[CommandHandler('', 'audit.log')]
final class DispatchInvoiceHandler
{
    /**
     * @return array{trace: list<string>, invoice: string}
     */
    public function handle(DispatchInvoice $command): array
    {
        return [
            'trace' => ['handler:dispatch-invoice'],
            'invoice' => $command->invoiceNumber,
        ];
    }
}
