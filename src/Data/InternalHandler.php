<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Data;

final readonly class InternalHandler
{
    /**
     * @param class-string $class
     */
    public function __construct(
        public string $class,
        public string $outputChannel,
    ) {
    }
}
