<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks;

use DifferentUniverse\CqbusMediator\Benchmarks\Concerns\Helper;
use DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Basic\BasicQuery;
use DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\Basic\BasicQueryHandler;
use DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithInternalHandler\WithInternalHandlerCommand;
use DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultipleInternalHandlers\WithMultipleInternalHandlersCommand;
use DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithMultiplePipelines\WithMultiplePipelinesCommand;
use DifferentUniverse\CqbusMediator\Benchmarks\Fixtures\WithPipeline\WithPipelineCommand;
use DifferentUniverse\CqbusMediator\Contracts\Mediator;
use DifferentUniverse\CqbusMediator\MediatorServiceProvider;
use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\Concerns\CreatesApplication;
use PhpBench\Attributes\BeforeMethods;
use PhpBench\Attributes\Iterations;
use PhpBench\Attributes\Revs;
use PhpBench\Attributes\Warmup;

final class DispatchBench
{
    use CreatesApplication;
    use Helper;

    private ?Application $app = null;

    private ?Mediator $mediator = null;

    public function setUpApplication(): void
    {
        $this->initializePaths();

        $this->app = $this->createApplication();

        $config = $this->app->make(Config::class);

        $config->set('mediator.discovery_paths', [$this->fixturesPath]);
        $config->set('mediator.cache_file_path', $this->cachePath);
        $config->set('mediator.global_pipelines', []);
        $config->set('mediator.command_pipelines', []);
        $config->set('mediator.query_pipelines', []);
    }

    public function setUpMediator(): void
    {
        $this->setUpApplication();

        $this->deleteCacheFile();

        $this->app->register(MediatorServiceProvider::class);

        $this->mediator = $this->app->make(Mediator::class);

        $this->flushPipelinesCache();
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    public function benchDirectCallHandler(): void
    {
        (new BasicQueryHandler())->handle(new BasicQuery());
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    #[BeforeMethods('setUpApplication')]
    public function benchCallHandlerViaContainer(): void
    {
        $this->app->make(BasicQueryHandler::class)->handle(new BasicQuery());
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    #[BeforeMethods('setUpMediator')]
    public function benchCallHandlerViaMediator(): void
    {
        $this->mediator->send(new BasicQuery());
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    #[BeforeMethods('setUpMediator')]
    public function benchCallHandlerWithPipeline(): void
    {
        $this->mediator->send(new WithPipelineCommand());
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    #[BeforeMethods('setUpMediator')]
    public function benchCallHandlerWithThreePipelines(): void
    {
        $this->mediator->send(new WithMultiplePipelinesCommand());
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    #[BeforeMethods('setUpMediator')]
    public function benchCallHandlerWithInternalHandler(): void
    {
        $this->mediator->send(new WithInternalHandlerCommand());
    }

    #[Revs(10000)]
    #[Iterations(5)]
    #[Warmup(2)]
    #[BeforeMethods('setUpMediator')]
    public function benchCallHandlerWithThreeInternalHandlers(): void
    {
        $this->mediator->send(new WithMultipleInternalHandlersCommand());
    }
}
