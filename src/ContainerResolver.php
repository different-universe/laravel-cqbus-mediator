<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator;

use DifferentUniverse\CqbusMediator\Contracts\ContainerResolver as ContainerResolverInterface;
use Illuminate\Container\Container;

class ContainerResolver implements ContainerResolverInterface
{
    public function getInstance(): Container
    {
        return Container::getInstance();
    }
}
