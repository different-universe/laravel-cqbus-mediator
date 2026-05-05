<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Console;

use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

class ClearCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'mediator:clear';

    /**
     * @var string
     */
    protected $description = 'Remove the mediator handlers cache file.';

    public function handle(): int
    {
        $this->info('Clearing mediator cache...');

        $file = MediatorConfig::getCacheFilePath();

        if (!\is_file($file)) {
            $this->info('Mediator cache file does not exist.');

            return static::SUCCESS;
        }

        try {
            if (!\unlink($file)) {
                throw new RuntimeException();
            }

            \clearstatcache(false, $file);
        } catch (Throwable $e) {
            $this->error("Failed to delete file {$file}.");

            if ($e->getMessage() !== '') {
                $this->error($e->getMessage());
            }

            return static::FAILURE;
        }

        $this->info('Mediator cache cleared successfully!');

        return static::SUCCESS;
    }
}
