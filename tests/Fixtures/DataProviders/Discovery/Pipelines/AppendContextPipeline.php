<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Pipelines;

final class AppendContextPipeline
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
