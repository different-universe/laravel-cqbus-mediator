<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithPipeline;

use Closure;

final class LocalPipeline
{
    /**
     * @param Closure(WithPipelineCommand): (WithPipelineCommand) $next
     */
    public function handle(WithPipelineCommand $request, Closure $next): WithPipelineCommand
    {
        $result = $next($request);
        $result->pipe = self::class;

        return $result;
    }
}
