<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\DataProviders;

use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Support\Reflector;

class DataProviderFactory
{
    public static function getDataProvider(): DataProvider
    {
        $cacheFile = MediatorConfig::getCacheFilePath();

        return \is_file($cacheFile)
            ? static::getDataProviderFromCache($cacheFile)
            : static::getDataProviderFromDiscovery(MediatorConfig::getDiscoveryPaths());
    }

    public static function getDataProviderFromCache(string $cacheFile): DataProvider
    {
        $data = require $cacheFile;

        return new CacheDataProvider($data['channel_handler_map'], $data['handlers'], $data['internal_handlers']);
    }

    /**
     * @param list<string> $discoveryPaths
     */
    public static function getDataProviderFromDiscovery(array $discoveryPaths): DataProvider
    {
        $data = Reflector::discoverMediatorClasses($discoveryPaths);

        return new DiscoveryDataProvider($data['channel_handler_map'], $data['handlers'], $data['internal_handlers']);
    }
}
