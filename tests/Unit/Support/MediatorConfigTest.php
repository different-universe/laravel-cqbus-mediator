<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Unit\Support;

use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use PHPUnit\Framework\TestCase;

final class MediatorConfigTest extends TestCase
{
    private Application $app;

    private string $appBasePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->appBasePath = \sys_get_temp_dir() . '/cqbus-mediator-config-' . \bin2hex(\random_bytes(8));
        \mkdir($this->appBasePath . '/app', 0777, true);
        \mkdir($this->appBasePath . '/bootstrap/cache', 0777, true);

        $this->app = new Application($this->appBasePath);
        $this->app->instance('config', new Repository([
            'mediator' => [
                'discovery_paths' => [$this->appBasePath . '/app/Domain'],
                'global_pipelines' => ['global.pipeline'],
                'command_pipelines' => ['command.pipeline'],
                'query_pipelines' => ['query.pipeline'],
                'root_namespace' => 'App\\Mediator',
                'handler_suffix' => 'Handler',
            ],
        ]));

        Facade::setFacadeApplication($this->app);
        MediatorConfig::flushCachedPipelines();
    }

    protected function tearDown(): void
    {
        MediatorConfig::flushCachedPipelines();
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);

        $this->deleteDirectory($this->appBasePath);

        parent::tearDown();
    }

    public function test_get_discovery_paths_returns_configured_array(): void
    {
        // Discovery paths should be returned as configured when an explicit array is provided.
        self::assertSame(
            [$this->appBasePath . '/app/Domain'],
            MediatorConfig::getDiscoveryPaths(),
        );
    }

    public function test_get_discovery_paths_wraps_single_string_value(): void
    {
        // A single discovery path string should be normalized into a one-item list.
        $this->app['config']->set('mediator.discovery_paths', $this->appBasePath . '/app/SinglePath');

        self::assertSame(
            [$this->appBasePath . '/app/SinglePath'],
            MediatorConfig::getDiscoveryPaths(),
        );
    }

    public function test_get_discovery_paths_falls_back_to_app_path(): void
    {
        // When discovery paths are not configured, the package should fall back to the application app path.
        $this->app['config']->set('mediator', [
            'global_pipelines' => ['global.pipeline'],
            'command_pipelines' => ['command.pipeline'],
            'query_pipelines' => ['query.pipeline'],
            'root_namespace' => 'App\\Mediator',
            'handler_suffix' => 'Handler',
        ]);

        self::assertSame(
            [$this->app->path()],
            MediatorConfig::getDiscoveryPaths(),
        );
    }

    public function test_get_cache_file_path_returns_mediator_cache_location_in_bootstrap_directory(): void
    {
        // The cache path should always target bootstrap/cache/mediator.php for the current application.
        self::assertSame(
            $this->app->bootstrapPath('cache/mediator.php'),
            MediatorConfig::getCacheFilePath(),
        );
    }

    public function test_get_root_namespace_returns_configured_value(): void
    {
        // The configured root namespace should be returned unchanged.
        self::assertSame('App\\Mediator', MediatorConfig::getRootNamespace());
    }

    public function test_get_handler_suffix_returns_configured_value(): void
    {
        // The configured handler suffix should be returned unchanged.
        self::assertSame('Handler', MediatorConfig::getHandlerSuffix());
    }

    public function test_get_command_pipelines_merges_global_and_command_specific_pipelines(): void
    {
        // Command pipelines should contain global pipelines first, followed by command-specific ones.
        self::assertSame(
            ['global.pipeline', 'command.pipeline'],
            MediatorConfig::getCommandPipelines(),
        );
    }

    public function test_get_query_pipelines_merges_global_and_query_specific_pipelines(): void
    {
        // Query pipelines should contain global pipelines first, followed by query-specific ones.
        self::assertSame(
            ['global.pipeline', 'query.pipeline'],
            MediatorConfig::getQueryPipelines(),
        );
    }

    public function test_pipeline_lists_are_cached_until_flush_is_called(): void
    {
        // Once pipeline lists are computed, config changes should not affect them until the internal cache is flushed.
        $initialCommandPipelines = MediatorConfig::getCommandPipelines();
        $initialQueryPipelines = MediatorConfig::getQueryPipelines();

        $this->app['config']->set('mediator.global_pipelines', ['updated.global']);
        $this->app['config']->set('mediator.command_pipelines', ['updated.command']);
        $this->app['config']->set('mediator.query_pipelines', ['updated.query']);

        self::assertSame($initialCommandPipelines, MediatorConfig::getCommandPipelines());
        self::assertSame($initialQueryPipelines, MediatorConfig::getQueryPipelines());

        MediatorConfig::flushCachedPipelines();

        self::assertSame(
            ['updated.global', 'updated.command'],
            MediatorConfig::getCommandPipelines(),
        );
        self::assertSame(
            ['updated.global', 'updated.query'],
            MediatorConfig::getQueryPipelines(),
        );
    }

    private function deleteDirectory(string $path): void
    {
        if (!\is_dir($path)) {
            return;
        }

        $items = \scandir($path);

        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $itemPath = $path . '/' . $item;

            if (\is_dir($itemPath)) {
                $this->deleteDirectory($itemPath);

                continue;
            }

            \unlink($itemPath);
        }

        \rmdir($path);
    }
}
