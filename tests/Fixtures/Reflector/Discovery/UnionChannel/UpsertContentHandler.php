<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Discovery\UnionChannel;

use DifferentUniverse\CqbusMediator\Attributes\Handlers\CommandHandler;

#[CommandHandler]
final class UpsertContentHandler
{
    public function handle(CreatePost|PublishPost $payload): string
    {
        return 'upserted';
    }
}
