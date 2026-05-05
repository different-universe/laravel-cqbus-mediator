<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks;

use DifferentUniverse\CqbusMediator\Benchmarks\Concerns\Helper;
use DifferentUniverse\CqbusMediator\DataProviders\DataProviderFactory;
use Illuminate\Contracts\Config\Repository as Config;
use Orchestra\Testbench\Concerns\CreatesApplication;
use PhpBench\Attributes\BeforeMethods;
use PhpBench\Attributes\Iterations;
use PhpBench\Attributes\Revs;
use PhpBench\Attributes\Warmup;

/**
 * Benchmark to compare the performance of auto-discovery vs cached loading.
 */
final class LoadDataProviderBench
{
    use CreatesApplication;
    use Helper;

    public function setUpDiscovery(): void
    {
        $this->initializePaths();
        $this->flushPipelinesCache();
    }

    #[Revs(2000)]
    #[Iterations(10)]
    #[Warmup(5)]
    #[BeforeMethods('setUpDiscovery')]
    public function benchDiscoveryLoad(): void
    {
        $provider = DataProviderFactory::getDataProviderFromDiscovery([$this->fixturesPath]);
    }

    public function setUpCache(): void
    {
        $this->initializePaths();

        $app = $this->createApplication();

        $config = $app->make(Config::class);

        $config->set('mediator.global_pipelines', []);
        $config->set('mediator.command_pipelines', []);
        $config->set('mediator.query_pipelines', []);

        $this->createCacheFile();
    }

    #[Revs(2000)]
    #[Iterations(10)]
    #[Warmup(2)]
    #[BeforeMethods('setUpCache')]
    public function benchCacheLoad(): void
    {
        $dataProvider = DataProviderFactory::getDataProviderFromCache($this->cachePath);
    }
}
