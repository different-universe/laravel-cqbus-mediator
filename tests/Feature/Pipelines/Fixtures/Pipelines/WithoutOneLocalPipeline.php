<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Pipelines\Fixtures\Pipelines;

use Closure;

final class WithoutOneLocalPipeline
{
    public function handle(mixed $payload, Closure $next): mixed
    {
        return TracePipelineSupport::wrap($payload, $next, 'local-without-one');
    }
}
