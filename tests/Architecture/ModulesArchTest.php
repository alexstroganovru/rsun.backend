<?php

declare(strict_types=1);

use App\Actions\AbstractAction as BaseAction;
use App\Data\AbstractData as BaseData;
use App\Enums\Contracts\EnumContract;
use App\Exceptions\AbstractException as BaseException;
use App\Models\AbstractModel as BaseModel;
use App\Repositories\AbstractRepository as BaseRepository;
use App\Services\AbstractService as BaseService;
use Default\User\Module\Entities\User;
use Illuminate\Database\Eloquent\Model as LaravelModel;
use Project\Default\Module\Entities\Project;
use Spatie\LaravelData\Data as SpatieData;

uses()->group('architecture', 'arch');

$modulesGroupBaseArch = [
    (object) ['name' => 'default'],

    (object) ['name' => 'shop'],
    (object) ['name' => 'payment'],
    (object) ['name' => 'warehouse'],

    (object) ['name' => 'project'],
    (object) ['name' => 'admin'],
];

$modulesGroupHttpArch = [
    (object) ['name' => 'project'],
    (object) ['name' => 'admin'],
];

collect($modulesGroupBaseArch)->each(static fn (object $moduleGroup) => moduleBaseArch($moduleGroup));
collect($modulesGroupHttpArch)->each(static fn (object $moduleGroup) => moduleHttpArch($moduleGroup));

function moduleBaseArch(object $moduleGroup): void
{
    $moduleDir = ucfirst($moduleGroup->name);

    arch('['.$moduleGroup->name.'] globals')
        ->expect($moduleDir)
        ->toUseStrictTypes()
        ->not->toUse(['die', 'dd', 'dump'])
        ->not->toHaveSuffix('Request')->ignoring($moduleGroup->globalsIgnoring ?? [])
        ->not->toHaveSuffix('Controller')->ignoring($moduleGroup->globalsIgnoring ?? []);

    collect(glob('app/Modules/'.$moduleDir.'/*', GLOB_ONLYDIR))
        ->map(static fn ($moduleName) => basename($moduleName))
        ->when(! empty($moduleGroup->filter), static fn ($modules) => $modules->filter($moduleGroup->filter))
        ->each(static function (string $moduleName) use ($moduleGroup): void {
            $archNamePrefix = '['.$moduleGroup->name.']['.mb_strtolower($moduleName).'] ';
            $moduleDir = ucfirst($moduleGroup->name).'\\'.$moduleName.'\Module\\';

            /** Actions */
            $actionsName = 'actions';
            if (! isset($moduleGroup->classes[$actionsName]) || (bool) $moduleGroup->classes[$actionsName]) {
                $actionsDir = $moduleDir.ucfirst($actionsName);
                $actionsContractsDir = $actionsDir.'\Contracts';
                $baseActionsClass = $actionsDir.'\Action';
                $actionsInIgnoring = [$actionsContractsDir];

                arch($archNamePrefix.$actionsName.'\action')
                    ->expect($baseActionsClass)
                    ->toBeAbstract()
                    ->toBeClass()
                    ->toExtend(BaseAction::class);

                arch($archNamePrefix.$actionsName)
                    ->expect($actionsDir)
                    ->not->toBeInterfaces()->ignoring($actionsContractsDir)
                    ->not->toBeTraits()
                    ->toHaveSuffix('Action')
                    ->toExtend($baseActionsClass)->ignoring($actionsInIgnoring);

                arch($archNamePrefix.$actionsName.'\contracts')->expect($actionsContractsDir)->toBeInterfaces();
            }

            /** Data */
            $dataName = 'data';
            if (! isset($moduleGroup->classes[$dataName]) || (bool) $moduleGroup->classes[$dataName]) {
                $dataDir = $moduleDir.ucfirst($dataName);
                $baseDataClass = $dataDir.'\Data';
                $dataContractsDir = $dataDir.'\Contracts';
                $dataInIgnoring = [$baseDataClass, $dataContractsDir];

                arch($archNamePrefix.$dataName.' base data')
                    ->expect($baseDataClass)
                    ->toBeAbstract()
                    ->toBeClass()
                    ->toExtend(BaseData::class);

                arch($archNamePrefix.$dataName)
                    ->expect($dataDir)
                    ->toHaveConstructor()->ignoring($dataInIgnoring)
                    ->not->toBeInterfaces()->ignoring($dataContractsDir)
                    ->not->toBeTraits()
                    ->toHaveSuffix('Data')->ignoring($dataInIgnoring)
                    ->toExtend($baseDataClass)->ignoring($dataInIgnoring);

                arch($archNamePrefix.$dataName.'\contracts')->expect($dataContractsDir)->toBeInterfaces();
            }

            /** Entities */
            $entitiesName = 'entities';
            if (! isset($moduleGroup->classes['entities']) || (bool) $moduleGroup->classes['entities']) {
                $entitiesDir = $moduleDir.ucfirst($entitiesName);
                $baseEntityClass = $entitiesDir.'\Entity';
                $entitiesContractsDir = $entitiesDir.'\Contracts';
                $entitiesTraitsDir = $entitiesDir.'\Traits';
                $entitiesInIgnoring = [$baseEntityClass, $entitiesContractsDir, $entitiesTraitsDir];

                arch($archNamePrefix.$entitiesName.' base entity')
                    ->expect($baseEntityClass)
                    ->toBeAbstract()
                    ->toBeClass()
                    ->toExtend(BaseModel::class);

                $logsPattern = 'app/Modules/'.ucfirst($moduleGroup->name).'/'.$moduleName.'/Module/'.ucfirst($entitiesName).'/*Log.php';
                $logs = collect(glob($logsPattern))
                    ->map(static fn (string $logFile) => basename($logFile, '.php'))
                    ->map(static fn (string $logFile) => $entitiesDir.'\\'.$logFile)
                    ->toArray();

                $statusesPattern = 'app/Modules/'.ucfirst($moduleGroup->name).'/'.$moduleName.'/Module/'.ucfirst($entitiesName).'/*Status.php';
                $statuses = collect(glob($statusesPattern))
                    ->map(static fn (string $statusFile) => basename($statusFile, '.php'))
                    ->map(static fn (string $statusFile) => $entitiesDir.'\\'.$statusFile)
                    ->toArray();

                arch($archNamePrefix.$entitiesName)
                    ->expect($entitiesDir)
                    ->not->toBeInterfaces()->ignoring($entitiesContractsDir)
                    ->not->toBeTraits()->ignoring($entitiesTraitsDir)
                    ->not->toHaveSuffix('Model')->ignoring($entitiesInIgnoring)
                    ->not->toHaveSuffix('Entity')->ignoring($entitiesInIgnoring)
                    ->toExtend($baseEntityClass)->ignoring([
                        User::class,
                        Project::class,
                        ...$logs,
                        ...$statuses,
                        ...$entitiesInIgnoring,
                    ]);

                arch($archNamePrefix.$entitiesName.'\contracts')->expect($entitiesContractsDir)->toBeInterfaces();
                arch($archNamePrefix.$entitiesName.'\traits')->expect($entitiesTraitsDir)->toBeTraits();
            }

            /** Enums */
            $enumsName = 'enums';
            if (! isset($moduleGroup->classes[$enumsName]) || (bool) $moduleGroup->classes[$enumsName]) {
                $enumsDir = $moduleDir.ucfirst($enumsName);
                $enumsContractsDir = $enumsDir.'\Contracts';
                $enumsInIgnoring = [$enumsContractsDir];

                arch($archNamePrefix.$enumsName)
                    ->expect($enumsDir)
                    ->toBeEnums()->ignoring($enumsInIgnoring)
                    ->toBeIntBackedEnums()->ignoring($enumsInIgnoring)
                    ->toHaveSuffix('Enum')->ignoring($enumsInIgnoring)
                    ->toImplement(EnumContract::class);

                arch($archNamePrefix.$enumsName.'\contracts')->expect($enumsContractsDir)->toBeInterfaces();
            }

            /** Exceptions */
            $exceptionsName = 'exceptions';
            if (! isset($moduleGroup->classes['exceptions']) || (bool) $moduleGroup->classes['exceptions']) {
                $exceptionsDir = $moduleDir.ucfirst($exceptionsName);
                $baseExceptionClass = $exceptionsDir.'\Exception';
                $exceptionsInIgnoring = [$baseExceptionClass];

                arch($archNamePrefix.$exceptionsName.' base exception')
                    ->expect($baseExceptionClass)
                    ->toBeAbstract()
                    ->toBeClass()
                    ->toExtend(BaseException::class);

                arch($archNamePrefix.$exceptionsName)
                    ->expect($exceptionsDir)
                    ->not->toBeInterfaces()
                    ->not->toBeTraits()
                    ->not->toHaveSuffix('Exception')->ignoring($exceptionsInIgnoring)
                    ->toExtend(BaseException::class);
            }

            /** Repositories */
            $repositoriesName = 'repositories';
            if (! isset($moduleGroup->classes[$repositoriesName]) || (bool) $moduleGroup->classes[$repositoriesName]) {
                $repositoriesDir = $moduleDir.ucfirst($repositoriesName);
                $baseRepositoryClass = $repositoriesDir.'\Repository';
                $repositoriesContractsDir = $repositoriesDir.'\Contracts';
                $repositoriesInIgnoring = [$repositoriesContractsDir];

                if ($moduleName === 'Default') {
                    $repositoriesPrefix = ucfirst($moduleGroup->name);
                } elseif (in_array($moduleGroup->name, ['project'], true)) {
                    $repositoriesPrefix = ucfirst($moduleGroup->name).$moduleName;
                } else {
                    $repositoriesPrefix = $moduleName;
                }

                arch($archNamePrefix.$repositoriesName.' base repository')
                    ->expect($baseRepositoryClass)
                    ->toBeAbstract()
                    ->toBeClass()
                    ->toExtend(BaseRepository::class);

                arch($archNamePrefix.$repositoriesName)
                    ->expect($repositoriesDir)
                    ->not->toBeInterfaces()->ignoring($repositoriesContractsDir)
                    ->not->toBeTraits()
                    ->toBeReadonly()->ignoring($repositoriesContractsDir)
                    ->toHavePrefix($repositoriesPrefix)->ignoring($baseRepositoryClass)
                    ->toHaveSuffix('Repository')->ignoring($repositoriesInIgnoring)
                    ->toExtend($baseRepositoryClass)->ignoring($repositoriesInIgnoring);

                arch($archNamePrefix.$repositoriesName.'\contracts')->expect($repositoriesContractsDir)->toBeInterfaces();
            }

            /** Services */
            $servicesName = 'services';
            if (! isset($moduleGroup->classes[$servicesName]) || (bool) $moduleGroup->classes[$servicesName]) {
                $servicesDir = $moduleDir.ucfirst($servicesName);
                $baseServiceClass = $servicesDir.'\Service';
                $servicesContractsDir = $servicesDir.'\Contracts';

                $serviceFactoryPattern = 'app/Modules/'.ucfirst($moduleGroup->name).'/'.$moduleName.'/Module/'.ucfirst($servicesName).'/*ServiceFactory.php';
                $serviceManagerPattern = 'app/Modules/'.ucfirst($moduleGroup->name).'/'.$moduleName.'/Module/'.ucfirst($servicesName).'/*Manager.php';

                $serviceFactories = collect(glob($serviceFactoryPattern))
                    ->map(static fn (string $file) => basename($file, '.php'))
                    ->map(static fn (string $file) => $servicesDir.'\\'.$file)
                    ->toArray();

                $serviceManagers = collect(glob($serviceManagerPattern))
                    ->map(static fn (string $file) => basename($file, '.php'))
                    ->map(static fn (string $file) => $servicesDir.'\\'.$file)
                    ->toArray();

                $servicesInIgnoring = [$servicesContractsDir, ...$serviceFactories, ...$serviceManagers];

                if ($moduleName === 'Default') {
                    $servicesPrefix = ucfirst($moduleGroup->name);
                } elseif (in_array($moduleGroup->name, ['project'], true)) {
                    $servicesPrefix = ucfirst($moduleGroup->name).$moduleName;
                } else {
                    $servicesPrefix = $moduleName;
                }

                arch($archNamePrefix.$servicesName.' base service')
                    ->expect($baseServiceClass)
                    ->toBeAbstract()
                    ->toBeClass()
                    ->toExtend(BaseService::class);

                arch($archNamePrefix.$servicesName)
                    ->expect($servicesDir)
                    ->not->toBeInterfaces()->ignoring($servicesContractsDir)
                    ->not->toBeTraits()
                    ->toHavePrefix($servicesPrefix)->ignoring($baseServiceClass)
                    ->toHaveSuffix('Service')->ignoring($servicesInIgnoring)
                    ->toExtend($baseServiceClass)->ignoring($servicesInIgnoring);

                arch($archNamePrefix.$servicesName.'\contracts')->expect($servicesContractsDir)->toBeInterfaces();
            }
        });
}

function moduleHttpArch(object $moduleGroup): void
{
    $moduleName = 'http';
    $moduleDir = ucfirst($moduleName).'\\'.ucfirst($moduleGroup->name).'\Module';
    $archNamePrefix = '['.$moduleGroup->name.']['.$moduleName.']';

    $globalsIgnoring = $moduleGroup->globalsIgnoring ?? [];

    arch($archNamePrefix.' globals')
        ->expect($moduleDir)
        ->toUseStrictTypes()
        ->not->toBeInterfaces()->ignoring($globalsIgnoring)
        ->not->toBeEnums()->ignoring($globalsIgnoring)
        ->not->toExtend(SpatieData::class)->ignoring($globalsIgnoring)
        ->not->toExtend(BaseException::class)->ignoring($globalsIgnoring)
        ->not->toExtend(LaravelModel::class)->ignoring($globalsIgnoring)
        ->not->toExtend(BaseRepository::class)->ignoring($globalsIgnoring)
        ->not->toExtend(BaseService::class)->ignoring($globalsIgnoring)
        ->not->toUse(['die', 'dd', 'dump']);

    collect(['web', 'api'])->each(static function (string $typeName) use ($archNamePrefix, $moduleDir): void {
        if (! isset($moduleGroup->{$typeName}) || (bool) $moduleGroup->{$typeName}) {
            /** Controllers */
            $controllersName = 'controllers';
            if (! isset($moduleGroup->classes[$controllersName]) || (bool) $moduleGroup->classes[$controllersName]) {
                $archControllersNamePrefix = $archNamePrefix.'['.$typeName.'] '.$controllersName.' ';
                $controllersDir = $moduleDir.'\Http\\'.ucfirst($controllersName).'\\'.ucfirst($typeName);
                $baseControllerClass = $controllersDir.'\\'.ucfirst($typeName).'Controller';
                $controllersInIgnoring = [$baseControllerClass];

                arch($archControllersNamePrefix.'base controller')
                    ->expect($baseControllerClass)
                    ->toExtend('App\Http\\'.ucfirst($controllersName).'\\'.ucfirst($typeName).'\\'.ucfirst($typeName).'Controller');

                arch($archControllersNamePrefix)
                    ->expect($controllersDir)
                    ->toExtend($baseControllerClass)
                    ->ignoring($controllersInIgnoring);
            }

            /** Requests */
            $requestsName = 'requests';
            if (! isset($moduleGroup->classes[$requestsName]) || (bool) $moduleGroup->classes[$requestsName]) {
                $archRequestsNamePrefix = $archNamePrefix.'['.$typeName.'] '.$requestsName.' ';
                $requestsDir = $moduleDir.'\Http\\'.ucfirst($requestsName).'\\'.ucfirst($typeName);
                $baseRequestClass = $requestsDir.'\\'.ucfirst($typeName).'Request';
                $requestsInIgnoring = [$baseRequestClass];

                arch($archRequestsNamePrefix.'base request')
                    ->expect($baseRequestClass)
                    ->toExtend('App\Http\\'.ucfirst($requestsName).'\\'.ucfirst($typeName).'\\'.ucfirst($typeName).'Request');

                arch($archRequestsNamePrefix)
                    ->expect($requestsDir)
                    ->toExtend($baseRequestClass)
                    ->ignoring($requestsInIgnoring);
            }
        }
    });
}
