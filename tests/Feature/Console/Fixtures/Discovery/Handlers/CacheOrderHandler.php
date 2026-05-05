<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Handlers;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;
use DifferentUniverse\CqbusMediator\Attributes\Pipelines\Pipeline;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Messages\CacheOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Pipelines\CacheLoggingPipeline;

#[CommandHandler('', 'audit.publish')]
#[Pipeline(CacheLoggingPipeline::class . ':slack')]
final class CacheOrderHandler
{
    public function handle(CacheOrder $command): array
    {
        return ['ok' => true];
    }
}
