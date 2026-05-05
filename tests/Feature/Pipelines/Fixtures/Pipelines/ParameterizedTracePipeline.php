<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines;

use Closure;

final class ParameterizedTracePipeline
{
    public function handle(mixed $payload, Closure $next, string $channel): mixed
    {
        return TracePipelineSupport::wrap($payload, $next, 'channel:' . $channel);
    }
}
