<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Fixtures\Reflector\Pipelines;

final class RemoveCommandPipeline
{
    public function handle(mixed $payload): mixed
    {
        return $payload;
    }
}
