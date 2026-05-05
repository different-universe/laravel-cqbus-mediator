<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Unit\DataProviders;

use DifferentUniverse\CqbusMediator\DataProviders\CacheDataProvider;
use DifferentUniverse\CqbusMediator\DataProviders\DataProviderFactory;
use DifferentUniverse\CqbusMediator\DataProviders\DiscoveryDataProvider;
use DifferentUniverse\CqbusMediator\Enums\HandlerType;
use DifferentUniverse\CqbusMediator\Exceptions\HandlerNotFoundException;
use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Internal\PublishAuditTrail;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Internal\StoreAuditTrail;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Messages\CreateInvoice;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Pipelines\AppendContextPipeline;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Pipelines\AppendTenantPipeline;
use DifferentUniverse\CqbusMediator\Tests\Fixtures\DataProviders\Discovery\Pipelines\RuntimeConfiguredHandler;
use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use PHPUnit\Framework\TestCase;

final class DataProviderTest extends TestCase
{
    private Application $app;

    private string $appBasePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->appBasePath = \sys_get_temp_dir() . '/cqbus-mediator-tests-' . \bin2hex(\random_bytes(8));
        \mkdir($this->appBasePath . '/app', 0777, true);
        \mkdir($this->appBasePath . '/bootstrap/cache', 0777, true);

        $this->app = new Application($this->appBasePath);
        $this->app->instance('config', new Repository([
            'mediator' => [
                'discovery_paths' => [],
                'global_pipelines' => [],
                'command_pipelines' => [],
                'query_pipelines' => [],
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

    public function test_discovery_data_provider_returns_handler_and_computes_pipelines_once_per_handler(): void
    {
        // DiscoveryDataProvider should derive pipelines lazily and then reuse the cached result on later reads.
        $this->setMediatorPipelines(
            global: [AppendContextPipeline::class],
            command: [AppendTenantPipeline::class],
            query: [],
        );

        $provider = new DiscoveryDataProvider(
            channelHandlerMap: [CreateInvoice::class => RuntimeConfiguredHandler::class],
            handlers: [
                RuntimeConfiguredHandler::class => [
                    'type' => HandlerType::CommandHandler,
                    'output_channel' => 'audit.store',
                ],
            ],
            internalHandlers: [],
        );

        $first = $provider->getHandler(CreateInvoice::class);

        $this->setMediatorPipelines(
            global: [],
            command: [],
            query: [],
        );

        $second = $provider->getHandler(CreateInvoice::class);

        self::assertSame(RuntimeConfiguredHandler::class, $first->class);
        self::assertSame('audit.store', $first->outputChannel);
        self::assertSame([
            AppendContextPipeline::class,
            AppendTenantPipeline::class,
            AppendTenantPipeline::class . ':handler',
        ], $first->pipelines);
        self::assertSame($first->pipelines, $second->pipelines);
    }

    public function test_discovery_data_provider_throws_when_handler_is_missing(): void
    {
        // Missing input channels should raise the public not found exception instead of failing with array access errors.
        $provider = new DiscoveryDataProvider([], [], []);

        $this->expectException(HandlerNotFoundException::class);
        $this->expectExceptionMessage('missing.channel');

        $provider->getHandler('missing.channel');
    }

    public function test_cache_data_provider_returns_precomputed_handler_data(): void
    {
        // CacheDataProvider should return the exact pipeline list that was already materialized into the cache payload.
        $provider = new CacheDataProvider(
            channelHandlerMap: ['invoices.cached' => RuntimeConfiguredHandler::class],
            handlers: [
                RuntimeConfiguredHandler::class => [
                    'pipelines' => [
                        AppendContextPipeline::class,
                        AppendTenantPipeline::class . ':cached',
                    ],
                    'output_channel' => 'audit.publish',
                ],
            ],
            internalHandlers: [],
        );

        $handler = $provider->getHandler('invoices.cached');

        self::assertSame(RuntimeConfiguredHandler::class, $handler->class);
        self::assertSame([
            AppendContextPipeline::class,
            AppendTenantPipeline::class . ':cached',
        ], $handler->pipelines);
        self::assertSame('audit.publish', $handler->outputChannel);
    }

    public function test_cache_data_provider_throws_when_handler_is_missing(): void
    {
        // Cache-backed lookups should expose the same not found behavior as runtime discovery mode.
        $provider = new CacheDataProvider([], [], []);

        $this->expectException(HandlerNotFoundException::class);
        $this->expectExceptionMessage('invoices.unknown');

        $provider->getHandler('invoices.unknown');
    }

    public function test_data_provider_returns_internal_handler_data(): void
    {
        // Internal handlers are shared by both provider implementations, so the base contract is tested once here.
        $provider = new CacheDataProvider(
            channelHandlerMap: [],
            handlers: [],
            internalHandlers: [
                'audit.store' => [
                    'class' => StoreAuditTrail::class,
                    'output_channel' => 'audit.publish',
                ],
            ],
        );

        $handler = $provider->getInternalHandler('audit.store');

        self::assertSame(StoreAuditTrail::class, $handler->class);
        self::assertSame('audit.publish', $handler->outputChannel);
    }

    public function test_data_provider_throws_when_internal_handler_is_missing(): void
    {
        // Missing internal channels should raise a dedicated not found exception with the channel name in the message.
        $provider = new CacheDataProvider([], [], []);

        $this->expectException(HandlerNotFoundException::class);
        $this->expectExceptionMessage('audit.missing');

        $provider->getInternalHandler('audit.missing');
    }

    public function test_data_provider_factory_builds_cache_provider_from_cache_file(): void
    {
        // getDataProviderFromCache() should hydrate the cached arrays into a CacheDataProvider instance.
        $cacheFile = $this->writeCacheFile([
            'channel_handler_map' => ['invoices.cached' => RuntimeConfiguredHandler::class],
            'handlers' => [
                RuntimeConfiguredHandler::class => [
                    'pipelines' => [AppendContextPipeline::class . ':cached'],
                    'output_channel' => 'audit.store',
                ],
            ],
            'internal_handlers' => [
                'audit.store' => [
                    'class' => PublishAuditTrail::class,
                    'output_channel' => '',
                ],
            ],
        ]);

        $provider = DataProviderFactory::getDataProviderFromCache($cacheFile);

        self::assertInstanceOf(CacheDataProvider::class, $provider);
        self::assertSame(
            [AppendContextPipeline::class . ':cached'],
            $provider->getHandler('invoices.cached')->pipelines,
        );
        self::assertSame(
            PublishAuditTrail::class,
            $provider->getInternalHandler('audit.store')->class,
        );
    }

    public function test_data_provider_factory_builds_runtime_provider_from_discovery_paths(): void
    {
        // getDataProviderFromDiscovery() should run discovery and return a RuntimeDataProvider ready for lookups.
        $this->setMediatorPipelines(
            global: [AppendContextPipeline::class],
            command: [AppendTenantPipeline::class],
            query: [],
        );

        $provider = DataProviderFactory::getDataProviderFromDiscovery([
            $this->fixturePath('Discovery'),
        ]);

        self::assertInstanceOf(DiscoveryDataProvider::class, $provider);
        self::assertSame(
            RuntimeConfiguredHandler::class,
            $provider->getHandler(CreateInvoice::class)->class,
        );
        self::assertSame(
            StoreAuditTrail::class,
            $provider->getInternalHandler('audit.store')->class,
        );
    }

    public function test_data_provider_factory_prefers_cache_file_when_it_exists(): void
    {
        // getDataProvider() should switch to cache mode whenever the configured cache file exists.
        $this->app['config']->set('mediator.discovery_paths', [$this->fixturePath('Discovery')]);

        $cacheFile = $this->writeCacheFile([
            'channel_handler_map' => ['invoices.cached' => RuntimeConfiguredHandler::class],
            'handlers' => [
                RuntimeConfiguredHandler::class => [
                    'pipelines' => [AppendTenantPipeline::class . ':cache'],
                    'output_channel' => '',
                ],
            ],
            'internal_handlers' => [],
        ], $this->app->bootstrapPath('cache/mediator.php'));

        $provider = DataProviderFactory::getDataProvider();

        self::assertInstanceOf(CacheDataProvider::class, $provider);
        self::assertSame($cacheFile, $this->app->bootstrapPath('cache/mediator.php'));
        self::assertSame(
            [AppendTenantPipeline::class . ':cache'],
            $provider->getHandler('invoices.cached')->pipelines,
        );
    }

    public function test_data_provider_factory_uses_discovery_when_cache_file_does_not_exist(): void
    {
        // Without a cache file, getDataProvider() should fall back to runtime discovery using configured paths.
        $this->app['config']->set('mediator.discovery_paths', [$this->fixturePath('Discovery')]);
        $this->setMediatorPipelines(
            global: [AppendContextPipeline::class],
            command: [],
            query: [],
        );

        $provider = DataProviderFactory::getDataProvider();

        self::assertInstanceOf(DiscoveryDataProvider::class, $provider);
        self::assertSame(
            [AppendContextPipeline::class, AppendTenantPipeline::class . ':handler'],
            $provider->getHandler(CreateInvoice::class)->pipelines,
        );
    }

    /**
     * @param array{
     * channel_handler_map: array<string, string>,
     * handlers: array<string, array{pipelines: list<string>, output_channel: string}>,
     * internal_handlers: array<string, array{class: string, output_channel: string}>
     * } $data
     */
    private function writeCacheFile(array $data, ?string $path = null): string
    {
        $path ??= $this->appBasePath . '/bootstrap/cache/provider.php';
        \file_put_contents($path, '<?php return ' . \var_export($data, true) . ';' . \PHP_EOL);

        return $path;
    }

    private function fixturePath(string $suffix): string
    {
        return \dirname(__DIR__, 2) . "/Fixtures/DataProviders/{$suffix}";
    }

    /**
     * @param list<class-string|string> $global
     * @param list<class-string|string> $command
     * @param list<class-string|string> $query
     */
    private function setMediatorPipelines(array $global, array $command, array $query): void
    {
        MediatorConfig::flushCachedPipelines();

        $this->app['config']->set('mediator.global_pipelines', $global);
        $this->app['config']->set('mediator.command_pipelines', $command);
        $this->app['config']->set('mediator.query_pipelines', $query);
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
