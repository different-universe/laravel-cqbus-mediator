<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithPipeline;

final class WithPipelineCommand
{
    public bool $ready = false;

    public ?string $pipe = null;
}
