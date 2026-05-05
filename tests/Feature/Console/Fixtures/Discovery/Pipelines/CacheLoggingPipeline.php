<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Pipelines;

use Closure;

final class CacheLoggingPipeline
{
    public function handle(mixed $payload, Closure $next, ?string $channel = null): mixed
    {
        return $next($payload);
    }
}
