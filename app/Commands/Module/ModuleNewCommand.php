<?php

declare(strict_types=1);

namespace App\Commands\Module;

use App\Commands\AbstractCommand;
use Artisan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Finder\SplFileInfo;

class ModuleNewCommand extends AbstractCommand
{
    public const string MODULE_PATH = 'app/Modules';

    public const string STUBS_FOLDER = 'stubs/module';

    public $name = 'module:new';

    public $description = 'Create a new module with all necessary components based on stubs.';

    private string $moduleName;

    private string $moduleLower;

    private string $moduleGroup = 'Default';

    private string $modulePath;

    public function handle(): int
    {
        $this->moduleName = $this->argument('name');
        $this->moduleLower = Str::lower($this->moduleName);
        $this->moduleGroup = ! empty($group = $this->argument('group')) ? $group : $this->moduleGroup;

        $this->modulePath = sprintf('%s/%s/%s', self::MODULE_PATH, $this->moduleGroup, $this->moduleName);

        // ---

        $this->info('Creating base module structure...');
        Artisan::call('module:make', ['name' => [$this->moduleName]]);
        sleep(1);

        $this->createDatabaseComponents();
        $this->createTestComponents();
        $this->createModuleComponents();

        $this->updateModuleJson();

        $this->info("Module [{$this->moduleGroup}::{$this->moduleName}] created successfully with all components.");

        return 0;
    }

    public function createTestComponents(): void
    {
        $this->info('Creating test components...');

        $this->handleFolders(['Feature', 'Unit'])
            ->map(static fn (string $directory): string => sprintf('/%s/%s', 'tests', $directory))
            ->each(fn (string $directory) => $this->createStubs($directory));
    }

    public function createDatabaseComponents(): void
    {
        $this->info('Creating database components...');

        $this->handleFolders(['factories', 'migrations', 'seeders'])
            ->map(static fn (string $directory): string => sprintf('/%s/%s', 'database', $directory))
            ->each(fn (string $directory) => $this->createStubs($directory));
    }

    public function createModuleComponents(): void
    {
        $this->info('Creating module components from stubs...');

        $this->handleFolders([
            'Actions',
            'Data',
            'Dictionaries',
            'Entities',
            'Enums',
            'Events',
            'Exceptions',
            'Providers',
            'Repositories',
            'Services',
        ])
            ->map(static fn (string $directory): string => sprintf('/%s/%s', 'Module', $directory))
            ->each(fn (string $directory) => $this->createStubs($directory));
    }

    public function updateModuleJson(): void
    {
        $this->info('Updating module.json...');

        if (File::exists($moduleJsonPath = base_path($this->modulePath.'/module.json'))) {
            $moduleJson = json_decode(File::get($moduleJsonPath), true, 512, JSON_THROW_ON_ERROR);

            $moduleJson['providers'] = [
                "{$this->moduleGroup}\\{$this->moduleName}\\Module\\Providers\\{$this->moduleName}ServiceProvider",
            ];

            $moduleJson['aliases'] = [];

            File::put($moduleJsonPath, json_encode($moduleJson, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }
    }

    protected function getArguments(): array
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the module to be created.'],
            ['group', InputArgument::OPTIONAL, 'The group of the module to be created.'],
        ];
    }

    private function handleFolders(array $folders): Collection
    {
        return collect($folders)
            ->map(static fn (string $directory): string => str_starts_with('/', $directory) ? '/'.$directory : $directory)
            ->map(static fn (string $directory): string => str_ends_with('/', $directory) ? mb_substr($directory, 0, -1) : $directory);
    }

    private function findStubs(string $directory): array
    {
        $stubsFolder = base_path(self::STUBS_FOLDER);

        if (! File::exists($stubsPath = $stubsFolder.$directory)) {
            return [];
        }

        return collect(File::allFiles($stubsPath))
            ->filter(static fn (SplFileInfo $file) => $file->getExtension() === 'stub')
            ->map(static fn (SplFileInfo $file) => str_replace(
                [$stubsFolder, '.stub'],
                ['', ''],
                $file->getRealPath()
            ))
            ->values()
            ->all();
    }

    private function createStubs(string $directory): void
    {
        if (! File::exists($path = base_path($this->modulePath.$directory))) {
            File::makeDirectory($path, 0755, true);
        }

        collect($this->findStubs($directory))
            ->each(fn (string $stub) => $this->createFromStub($stub));
    }

    private function createFromStub(string $stubName): void
    {
        $stubPath = base_path(self::STUBS_FOLDER.$stubName);

        if (! File::exists(sprintf('%s.%s', $stubPath, 'stub'))) {
            $this->warn("Stub not found: {$stubPath}");
            return;
        }

        $content = $this->generateContent($stubPath);
        $targetPath = mb_trim($this->getTargetPath($stubName), '/');

        if (! File::exists($directory = dirname($targetPath))) {
            File::makeDirectory($directory, 0755, true);
        }

        File::put($targetPath, $content);

        $this->line("Created: {$targetPath}");
    }

    private function getTargetPath(string $stubName): string
    {
        $stubName = $this->handleTargetPath($stubName);

        if (Str::contains($stubName, '/')) {
            $parts = explode('/', $stubName);

            $fileName = str_replace('Module', $this->moduleName, array_pop($parts));
            $directory = str_replace('Module', $this->moduleName, implode('/', array_filter($parts)));

            return str_replace(
                sprintf('/%s/%s/', $this->moduleName, $this->moduleName),
                sprintf('/%s/%s/', $this->moduleName, 'Module'),
                sprintf('%s/%s/%s.%s', $this->modulePath, $directory, $fileName, 'php')
            );
        }

        return sprintf('%s/%s.%s', $this->modulePath, $stubName, 'php');
    }

    private function handleTargetPath(string $stubName): string
    {
        if (str_ends_with($stubName, 'create_module_table')) {
            $stubName = str_replace('create_module_table', sprintf(
                '%s_%s_create_%s_table',
                Str::snake(now()->format('Y_m_d')),
                now()->format('His'),
                Str::plural($this->moduleLower)
            ), $stubName);
        }

        return $stubName;
    }

    private function generateContent(string $stubPath): string
    {
        return str_replace(
            ['$MODULE_GROUP$', '$MODULE_NAME$', '$MODULE_NAME_LOWER$', '$MODULE$', '$LOWER_NAME$'],
            [$this->moduleGroup, $this->moduleName, $this->moduleLower, $this->moduleName, $this->moduleLower],
            File::get(sprintf('%s.%s', $stubPath, 'stub'))
        );
    }
}
