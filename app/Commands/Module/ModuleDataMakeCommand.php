<?php

declare(strict_types=1);

namespace App\Commands\Module;

use Illuminate\Support\Str;
use Nwidart\Modules\Commands\Make\GeneratorCommand;
use Nwidart\Modules\Support\Config\GenerateConfigReader;
use Nwidart\Modules\Support\Stub;
use Nwidart\Modules\Traits\ModuleCommandTrait;
use Symfony\Component\Console\Input\InputArgument;

class ModuleDataMakeCommand extends GeneratorCommand
{
    use ModuleCommandTrait;

    protected $argumentName = 'name';

    protected $name = 'module:make-data';

    protected $description = 'Create a new data class for the specified module.';

    public function getDefaultNamespace(): string
    {
        return config('modules.paths.generator.data.namespace')
            ?? mb_ltrim(config('modules.paths.generator.data.path', 'Data'), config('modules.paths.app_folder', ''));
    }

    protected function getArguments(): array
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the data class.'],
            ['module', InputArgument::OPTIONAL, 'The name of module will be used.'],
        ];
    }

    protected function getTemplateContents(): string
    {
        $module = $this->laravel['modules']->findOrFail($this->getModuleName());

        return (new Stub($this->getStubName(), [
            'NAMESPACE' => $this->getClassNamespace($module),
            'CLASS' => $this->getClass(),
        ]))->render();
    }

    protected function getDestinationFilePath(): string
    {
        $path = $this->laravel['modules']->getModulePath($this->getModuleName());

        $resourcePath = GenerateConfigReader::read('data');

        return $path.$resourcePath->getPath().'/'.$this->getFileName().'.php';
    }

    protected function getStubName(): string
    {
        return '/data.stub';
    }

    private function getFileName(): string
    {
        return Str::studly($this->argument('name'));
    }
}
