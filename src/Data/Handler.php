<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Data;

final readonly class Handler
{
    /**
     * @param class-string $class
     * @param list<class-string|string> $pipelines
     */
    public function __construct(
        public string $class,
        public array $pipelines,
        public string $outputChannel,
    ) {
    }
}
