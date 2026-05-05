<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests;

use DifferentUniverse\CqbusMediator\MediatorServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    /**
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            MediatorServiceProvider::class,
        ];
    }
}
