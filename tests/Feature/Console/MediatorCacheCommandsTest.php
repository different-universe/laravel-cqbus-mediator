<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Tests\Feature\Console;

use DifferentUniverse\CqbusMediator\Exceptions\InvalidHandlerException;
use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Tests\Concerns\AssertsExceptionMessages;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Handlers\CacheOrderHandler;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Internal\PublishAuditTrail;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Messages\CacheOrder;
use DifferentUniverse\CqbusMediator\Tests\Feature\Console\Fixtures\Discovery\Pipelines\CacheLoggingPipeline;
use DifferentUniverse\CqbusMediator\Tests\TestCase;

final class MediatorCacheCommandsTest extends TestCase
{
    use AssertsExceptionMessages;

    private ?string $temporaryCacheRoot = null;

    protected function setUp(): void
    {
        parent::setUp();

        MediatorConfig::flushCachedPipelines();
        $this->app['config']->set('mediator.discovery_paths', [
            \dirname(__DIR__, 2) . '/Feature/Console/Fixtures/Discovery',
        ]);
        $this->app['config']->set('mediator.global_pipelines', []);
        $this->app['config']->set('mediator.command_pipelines', []);
        $this->app['config']->set('mediator.query_pipelines', []);

        $this->deleteCacheFileIfExists();
    }

    protected function tearDown(): void
    {
        MediatorConfig::flushCachedPipelines();
        $this->deleteCacheFileIfExists();
        $this->deleteTemporaryCacheRoot();

        parent::tearDown();
    }

    public function test_mediator_cache_creates_cache_file_with_expected_structure(): void
    {
        // mediator:cache should build the cache file and persist channel_handler_map, handlers, and internal_handlers.
        $this->artisan('mediator:cache')
            ->expectsOutput('Caching mediator handlers...')
            ->expectsOutput('Mediator handlers cached successfully!')
            ->assertSuccessful();

        $cacheFile = MediatorConfig::getCacheFilePath();

        self::assertFileExists($cacheFile);

        /** @var array{
         * channel_handler_map: array<string, string>,
         * handlers: array<string, array{pipelines: list<string>, output_channel: string}>,
         * internal_handlers: array<string, array{class: string, output_channel: string}>
         * } $data
         */
        $data = require $cacheFile;

        self::assertSame(CacheOrderHandler::class, $data['channel_handler_map'][CacheOrder::class]);
        self::assertSame([
            'pipelines' => [CacheLoggingPipeline::class . ':slack'],
            'output_channel' => 'audit.publish',
        ], $data['handlers'][CacheOrderHandler::class]);
        self::assertSame([
            'class' => PublishAuditTrail::class,
            'output_channel' => '',
        ], $data['internal_handlers']['audit.publish']);
    }

    public function test_mediator_cache_preserves_pipeline_parameters(): void
    {
        // Parameterized pipeline strings should be stored in the cache file without losing their suffix arguments.
        $this->artisan('mediator:cache')->assertSuccessful();

        /** @var array{
         * handlers: array<string, array{pipelines: list<string>, output_channel: string}>
         * } $data
         */
        $data = require MediatorConfig::getCacheFilePath();

        self::assertSame(
            [CacheLoggingPipeline::class . ':slack'],
            $data['handlers'][CacheOrderHandler::class]['pipelines'],
        );
    }

    public function test_mediator_cache_fails_when_temporary_file_cannot_be_written(): void
    {
        // A missing cache directory should produce a failed command instead of reporting a successful cache write.
        $this->temporaryCacheRoot = \sys_get_temp_dir() . '/cqbus-mediator-cache-tests-' . \bin2hex(\random_bytes(8));
        $this->app['config']->set('mediator.cache_file_path', $this->temporaryCacheRoot . '/missing/mediator.php');

        $this->artisan('mediator:cache')
            ->expectsOutputToContain('Failed to write to temporary file')
            ->assertFailed();
    }

    public function test_mediator_cache_fails_when_cache_file_cannot_be_replaced(): void
    {
        // If the final cache path is a directory, writing the temp file can succeed while the rename still fails.
        $this->temporaryCacheRoot = \sys_get_temp_dir() . '/cqbus-mediator-cache-tests-' . \bin2hex(\random_bytes(8));
        \mkdir($this->temporaryCacheRoot . '/cache-target', 0777, true);
        $this->app['config']->set('mediator.cache_file_path', $this->temporaryCacheRoot . '/cache-target');

        $this->artisan('mediator:cache')
            ->expectsOutputToContain('Failed to rename temporary file')
            ->assertFailed();
    }

    public function test_mediator_cache_validates_pipeline_handlers_before_writing_cache_file(): void
    {
        // Cache generation should fail early when a configured pipeline cannot be executed as a handler-like class.
        $this->app['config']->set('mediator.discovery_paths', [
            \dirname(__DIR__, 2) . '/Feature/Console/Fixtures/InvalidPipeline',
        ]);

        $this->assertExceptionMessageContainsParts(
            InvalidHandlerException::class,
            fn (): int => $this->artisan('mediator:cache')->run(),
            ['MissingHandlePipeline', 'must have a handle method'],
        );
    }

    public function test_mediator_clear_removes_existing_cache_file(): void
    {
        // mediator:clear should delete an existing cache file and report success.
        $this->artisan('mediator:cache')->assertSuccessful();
        self::assertFileExists(MediatorConfig::getCacheFilePath());

        $this->artisan('mediator:clear')
            ->expectsOutput('Clearing mediator cache...')
            ->expectsOutput('Mediator cache cleared successfully!')
            ->assertSuccessful();

        self::assertFileDoesNotExist(MediatorConfig::getCacheFilePath());
    }

    public function test_mediator_clear_is_successful_when_cache_file_is_missing(): void
    {
        // mediator:clear should be idempotent and succeed even when the cache file does not exist yet.
        $this->artisan('mediator:clear')
            ->expectsOutput('Clearing mediator cache...')
            ->expectsOutput('Mediator cache file does not exist.')
            ->assertSuccessful();
    }

    private function deleteCacheFileIfExists(): void
    {
        $cacheFile = MediatorConfig::getCacheFilePath();

        if (\is_file($cacheFile)) {
            \unlink($cacheFile);
            \clearstatcache(false, $cacheFile);
        }
    }

    private function deleteTemporaryCacheRoot(): void
    {
        if ($this->temporaryCacheRoot === null || !\is_dir($this->temporaryCacheRoot)) {
            return;
        }

        $this->deleteDirectory($this->temporaryCacheRoot);
    }

    private function deleteDirectory(string $path): void
    {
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
