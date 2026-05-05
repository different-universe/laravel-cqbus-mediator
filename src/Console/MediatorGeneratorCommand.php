<?php

declare(strict_types=1);

namespace DifferentUniverse\CqbusMediator\Console;

use DifferentUniverse\CqbusMediator\Support\MediatorConfig;
use Illuminate\Console\GeneratorCommand;
use Override;
use Symfony\Component\Console\Input\InputOption;

abstract class MediatorGeneratorCommand extends GeneratorCommand
{
    protected function resolveStub(string $name): string
    {
        $stub = "stubs/mediator.{$name}.stub";

        $customPath = $this->laravel->basePath($stub);

        if ($this->files->isFile($customPath)) {
            return $customPath;
        }

        return __DIR__ . '/../../' . $stub;
    }

    /**
     * @param string $rootNamespace
     */
    #[Override]
    protected function getDefaultNamespace($rootNamespace): string
    {
        $mediatorRootNamespace = \trim(MediatorConfig::getRootNamespace(), ' \\');

        if ($mediatorRootNamespace === '') {
            return $rootNamespace;
        }

        $rootNamespace .= '\\';

        if (\str_starts_with($mediatorRootNamespace, $rootNamespace)) {
            return $mediatorRootNamespace;
        }

        return $rootNamespace . $mediatorRootNamespace;
    }

    /**
     * @param string $name
     */
    #[Override]
    protected function qualifyClass($name): string
    {
        $suffix = \trim(MediatorConfig::getHandlerSuffix());

        if ($suffix !== '') {
            $suffix = \ucfirst($suffix);

            if (!\str_ends_with($name, $suffix)) {
                $name .= $suffix;
            }
        }

        return parent::qualifyClass($name);
    }

    /**
     * @param string $name
     */
    #[Override]
    protected function buildClass($name): string
    {
        $stub = parent::buildClass($name);
        $class = \str_replace($this->getNamespace($name) . '\\', '', $name);

        return \str_replace('{{ input_channel }}', $class, $stub);
    }

    #[Override]
    protected function getOptions(): array
    {
        return [
            ['force', 'f', InputOption::VALUE_NONE, 'Create the handler class even if the file already exists.'],
        ];
    }
}
