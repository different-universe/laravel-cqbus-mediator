<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Console;

use DifferentUniverse\CqbusMediator\Enums\HandlerType;
use DifferentUniverse\CqbusMediator\Exceptions\InvalidHandlerException;
use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use DifferentUniverse\CqbusMediator\Support\Reflector;
use Illuminate\Console\Command;
use ReflectionException;
use RuntimeException;
use Throwable;

class CacheCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'mediator:cache';

    /**
     * @var string
     */
    protected $description = 'Create a cache file for the mediator handlers.';

    /**
     * @throws InvalidHandlerException
     * @throws ReflectionException
     */
    public function handle(): int
    {
        $this->info('Caching mediator handlers...');

        $data = Reflector::discoverMediatorClasses(MediatorConfig::getDiscoveryPaths());
        $handlers = [];

        /**
         * @var class-string $class
         * @var array{type: HandlerType, output_channel: string} $handlerData
         */
        foreach ($data['handlers'] as $class => $handlerData) {
            $pipelines = Reflector::getPipelines($class, $handlerData['type']);

            foreach ($pipelines as $pipeline) {
                $pipeline = \explode(':', $pipeline, 2)[0];
                Reflector::validateHandler($pipeline);
            }

            $handlers[$class] = [
                'pipelines' => $pipelines,
                'output_channel' => $handlerData['output_channel'],
            ];
        }

        $data['handlers'] = $handlers;

        $content = '<?php return ' . \var_export($data, true) . ';' . \PHP_EOL;
        $hash = \hash('md5', $content);
        $file = MediatorConfig::getCacheFilePath();
        $tmpFile = \dirname($file) . "/mediator_{$hash}.php";

        try {
            if (!\file_put_contents($tmpFile, $content, \LOCK_EX)) {
                throw new RuntimeException();
            }
        } catch (Throwable $e) {
            $this->error("Failed to write to temporary file {$tmpFile}.");

            if ($e->getMessage() !== '') {
                $this->error($e->getMessage());
            }

            return static::FAILURE;
        }

        try {
            if (!\rename($tmpFile, $file)) {
                throw new RuntimeException();
            }
        } catch (Throwable $e) {
            $this->error("Failed to rename temporary file {$tmpFile} to {$file}.");

            if ($e->getMessage() !== '') {
                $this->error($e->getMessage());
            }

            return static::FAILURE;
        }

        $this->info('Mediator handlers cached successfully!');

        return static::SUCCESS;
    }
}
