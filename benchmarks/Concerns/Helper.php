<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Benchmarks\Concerns;

use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Support\Reflector;

trait Helper
{
    private ?string $fixturesPath = null;

    private ?string $cachePath = null;

    private function initializePaths(): void
    {
        $this->fixturesPath = __DIR__ . '/../Fixtures';
        $this->cachePath = __DIR__ . '/../../.benchmarks.cache/mediator.php';
    }

    private function createCacheFile(): void
    {
        $data = Reflector::discoverMediatorClasses([$this->fixturesPath]);
        $handlers = [];

        foreach ($data['handlers'] as $handlerClass => $handlerData) {
            $pipelines = Reflector::getPipelines($handlerClass, $handlerData['type']);

            $handlers[$handlerClass] = [
                'pipelines' => $pipelines,
                'output_channel' => $handlerData['output_channel'],
            ];
        }

        $data['handlers'] = $handlers;

        $content = '<?php return ' . \var_export($data, true) . ';' . \PHP_EOL;
        $cacheDir = \dirname($this->cachePath);

        if (!\is_dir($cacheDir)) {
            \mkdir($cacheDir, 0755, true);
        }

        \file_put_contents($this->cachePath, $content, \LOCK_EX);

        $this->flushPipelinesCache();
    }

    private function flushPipelinesCache(): void
    {
        MediatorConfig::flushCachedPipelines();
    }

    private function deleteCacheFile(): void
    {
        if (\is_file($this->cachePath)) {
            \unlink($this->cachePath);
            \clearstatcache(false, $this->cachePath);
        }
    }
}
