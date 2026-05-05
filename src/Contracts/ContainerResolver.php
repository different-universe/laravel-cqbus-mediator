<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Contracts;

use Illuminate\Contracts\Container\Container;

interface ContainerResolver
{
    public function getInstance(): Container;
}
