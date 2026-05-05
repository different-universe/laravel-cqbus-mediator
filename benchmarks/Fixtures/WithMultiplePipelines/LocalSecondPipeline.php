<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultiplePipelines;

use Closure;

final class LocalSecondPipeline
{
    /**
     * @param Closure(WithMultiplePipelinesCommand): (WithMultiplePipelinesCommand) $next
     */
    public function handle(WithMultiplePipelinesCommand $request, Closure $next): WithMultiplePipelinesCommand
    {
        $result = $next($request);
        $result->pipes[] = self::class;

        return $result;
    }
}
