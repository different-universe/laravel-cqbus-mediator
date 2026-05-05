<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Attributes\Pipelines;

abstract readonly class AbstractPipeline
{
    /**
     * @var list<class-string|string>
     */
    public array $pipes;

    /**
     * @param class-string|string ...$pipes
     */
    public function __construct(string ...$pipes)
    {
        $this->pipes = $pipes;
    }
}
