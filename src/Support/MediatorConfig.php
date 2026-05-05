<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

class MediatorConfig
{
    /**
     * @var list<class-string|string>|null
     */
    protected static ?array $commandPipelines = null;

    /**
     * @var list<class-string|string>|null
     */
    protected static ?array $queryPipelines = null;

    /**
     * @return list<string>
     */
    public static function getDiscoveryPaths(): array
    {
        return Arr::wrap(
            Config::get('mediator.discovery_paths') ?? App::path(),
        );
    }

    public static function getCacheFilePath(): string
    {
        return Config::get('mediator.cache_file_path') ?? App::bootstrapPath('cache/mediator.php');
    }

    public static function getRootNamespace(): string
    {
        return Config::get('mediator.root_namespace') ?? '';
    }

    public static function getHandlerSuffix(): string
    {
        return Config::get('mediator.handler_suffix') ?? '';
    }

    /**
     * @return list<class-string|string>
     */
    public static function getCommandPipelines(): array
    {
        return static::$commandPipelines ??= \array_merge(
            static::getGlobalPipelines(),
            Arr::wrap(
                Config::get('mediator.command_pipelines') ?? [],
            ),
        );
    }

    /**
     * @return list<class-string|string>
     */
    public static function getQueryPipelines(): array
    {
        return static::$queryPipelines ??= \array_merge(
            static::getGlobalPipelines(),
            Arr::wrap(
                Config::get('mediator.query_pipelines') ?? [],
            ),
        );
    }

    /**
     * @return list<class-string|string>
     */
    protected static function getGlobalPipelines(): array
    {
        return Arr::wrap(
            Config::get('mediator.global_pipelines') ?? [],
        );
    }

    public static function flushCachedPipelines(): void
    {
        static::$commandPipelines = null;
        static::$queryPipelines = null;
    }
}
