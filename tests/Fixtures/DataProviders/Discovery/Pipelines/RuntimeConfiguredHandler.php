<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Pipelines;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Messages\CreateInvoice;

#[CommandHandler('', 'audit.store')]
#[Pipeline(AppendTenantPipeline::class . ':handler')]
final class RuntimeConfiguredHandler
{
    public function handle(CreateInvoice $command): string
    {
        return 'ok';
    }
}
