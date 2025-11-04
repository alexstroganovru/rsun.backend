<?php

declare(strict_types=1);

use App\Actions\AbstractAction;
use App\Commands\AbstractCommand;
use App\Data\AbstractData as BaseData;
use App\Enums\Contracts\EnumContract;
use App\Exceptions\AbstractException as BaseException;
use App\Http\Controllers\AbstractController as BaseController;
use App\Http\Controllers\Api\AbstractApiController;
use App\Http\Controllers\Web\AbstractWebController;
use App\Http\Requests\AbstractRequest as BaseRequest;
use App\Http\Requests\Api\AbstractApiAbstractRequest;
use App\Http\Requests\Web\AbstractWebRequest;
use App\Models\AbstractModel;
use App\Repositories\AbstractRepository;
use App\Services\AbstractService;
use App\Services\Migration;

uses()->group('architecture', 'arch');

$archNamePrefix = '[base] ';

arch($archNamePrefix.'globals')
    ->expect('App')
    ->toUseStrictTypes()
    ->not->toUse(['die', 'dd', 'dump']);

/** Actions */
$actionsDir = 'App\Actions';
$actionsContractsDir = $actionsDir.'\Contracts';
$actionsInIgnoring = [$actionsContractsDir];

arch($archNamePrefix.'actions')
    ->expect($actionsDir)
    ->toBeAbstract()->ignoring($actionsInIgnoring)
    ->toHaveSuffix('Action')->ignoring($actionsInIgnoring)
    ->toExtend(AbstractAction::class)->ignoring([AbstractAction::class, ...$actionsInIgnoring]);

arch($archNamePrefix.'actions\contracts')->expect($actionsContractsDir)->toBeInterfaces();

/** Commands */
$commandsDir = 'App\Commands';
$commandsContractsDir = $commandsDir.'\Contracts';
$commandsInIgnoring = [$commandsDir.'\Module', $commandsDir.'\Database', $commandsContractsDir];

arch($archNamePrefix.'commands')
    ->expect($commandsDir)
    ->toBeAbstract()->ignoring($commandsInIgnoring)
    ->toHaveSuffix('Command')->ignoring([$commandsContractsDir])
    ->toExtend(AbstractCommand::class)->ignoring([AbstractCommand::class, ...$commandsInIgnoring]);

arch($archNamePrefix.'commands\contracts')->expect($commandsContractsDir)->toBeInterfaces();

/** Data */
$dataDir = 'App\Data';
$dataContractsDir = $dataDir.'\Contracts';
$dataInIgnoring = [$dataContractsDir];

arch($archNamePrefix.'data')
    ->expect($dataDir)
    ->toBeAbstract()->ignoring($dataInIgnoring)
    ->toHaveSuffix('Data')->ignoring($dataInIgnoring)
    ->toExtend(BaseData::class)->ignoring([BaseData::class, ...$dataInIgnoring]);

arch($archNamePrefix.'data\contracts')->expect('App\Data\Contracts')->toBeInterfaces();

/** Enums */
$enumsDir = 'App\Enums';
$enumsContractsDir = $enumsDir.'\Contracts';
$enumsInIgnoring = [$enumsContractsDir];

arch($archNamePrefix.'enums')
    ->expect($enumsDir)
    ->toBeEnums()->ignoring($enumsInIgnoring)
    ->toBeIntBackedEnums()->ignoring($enumsInIgnoring)
    ->toImplement(EnumContract::class)->ignoring($enumsInIgnoring)
    ->toHaveSuffix('Enum')->ignoring($enumsInIgnoring);

arch($archNamePrefix.'enums\contracts')->expect($enumsContractsDir)->toBeInterfaces();

/** Exceptions */
$exceptionDir = 'App\Exceptions';
$exceptionInIgnoring = [BaseException::class];

arch($archNamePrefix.'exceptions')
    ->expect($exceptionDir)
    ->toBeAbstract()
    ->not->toHaveSuffix('Exception')->ignoring($exceptionInIgnoring)
    ->toExtend(BaseException::class)->ignoring([BaseException::class, ...$exceptionInIgnoring]);

/** Helpers */
$helpersDir = 'App\Helpers';
$helpersInIgnoring = [];

// arch('base helpers')->expect($helpersDir)->toHaveSuffix('Helpers')->ignoring($helpersInIgnoring);

/** Http */
$controllersDir = 'App\Http\Controllers';
$controllersWebDir = $controllersDir.'\Web';
$controllersApiDir = $controllersDir.'\Api';
$controllersInIgnoring = [];
$controllersWebInIgnoring = [];
$controllersApiInIgnoring = [];

arch($archNamePrefix.'http\controllers')
    ->expect($controllersDir)
    ->toBeAbstract()
    ->toHaveSuffix('Controller')->ignoring($controllersInIgnoring)
    ->toExtend(BaseController::class)->ignoring([BaseController::class, ...$controllersInIgnoring]);

arch($archNamePrefix.'http\controllers\web')
    ->expect($controllersWebDir)
    ->toHaveSuffix('WebController')->ignoring($controllersWebInIgnoring)
    ->toExtend(AbstractWebController::class)->ignoring([BaseController::class, ...$controllersWebInIgnoring]);

arch($archNamePrefix.'http\controllers\api')
    ->expect($controllersApiDir)
    ->toHaveSuffix('ApiController')->ignoring($controllersApiInIgnoring)
    ->toExtend(AbstractApiController::class)->ignoring([AbstractApiController::class, ...$controllersApiInIgnoring]);

// ---
$requestsDir = 'App\Http\Requests';
$requestsWebDir = $requestsDir.'\Web';
$requestsApiDir = $requestsDir.'\Api';
$requestsInIgnoring = [];
$requestsWebInIgnoring = [];
$requestsApiInIgnoring = [];

arch($archNamePrefix.'http\requests')
    ->expect($requestsDir)
    ->toBeAbstract()
    ->toHaveSuffix('Request')->ignoring($requestsInIgnoring)
    ->toExtend(BaseRequest::class)->ignoring([BaseRequest::class, ...$requestsInIgnoring]);

arch($archNamePrefix.'http\requests\web')
    ->expect($requestsWebDir)
    ->toHaveSuffix('WebRequest')->ignoring($requestsWebInIgnoring)
    ->toExtend(AbstractWebRequest::class)->ignoring([AbstractWebRequest::class, ...$requestsWebInIgnoring]);

arch($archNamePrefix.'http\requests\api')
    ->expect($requestsApiDir)
    ->toHaveSuffix('ApiRequest')->ignoring($requestsApiInIgnoring)
    ->toExtend(AbstractApiAbstractRequest::class)->ignoring([AbstractApiAbstractRequest::class, ...$requestsApiInIgnoring]);

/** Entities */
$entitiesDir = 'App\Models';
$entitiesTraitsDir = $entitiesDir.'\Traits';
$entitiesContractsDir = $entitiesDir.'\Contracts';
$entitiesInIgnoring = [$entitiesTraitsDir, $entitiesContractsDir];

arch($archNamePrefix.'models')
    ->expect($entitiesDir)
    ->toBeAbstract()->ignoring($entitiesInIgnoring)
    ->toHaveSuffix('Model')->ignoring($entitiesInIgnoring)
    ->toExtend(AbstractModel::class)->ignoring([AbstractModel::class, ...$entitiesInIgnoring]);

arch($archNamePrefix.'models\traits')->expect($entitiesTraitsDir)->toBeTrait();
arch($archNamePrefix.'models\contracts')->expect($entitiesContractsDir)->toBeInterfaces();

/** Repositories */
$repositoriesDir = 'App\Repositories';
$repositoriesInIgnoring = [];

arch($archNamePrefix.'repositories')
    ->expect($repositoriesDir)
    ->toBeAbstract()
    ->toHaveSuffix('Repository')->ignoring($repositoriesInIgnoring)
    ->toExtend(AbstractRepository::class)->ignoring([AbstractRepository::class, ...$repositoriesInIgnoring]);

/** Services */
$servicesDir = 'App\Services';
$servicesInIgnoring = [Migration::class];

arch($archNamePrefix.'services')
    ->expect($servicesDir)
    ->toBeAbstract()->ignoring($servicesInIgnoring)
    ->toHaveSuffix('Service')->ignoring($servicesInIgnoring)
    ->toExtend(AbstractService::class)->ignoring([AbstractService::class, ...$servicesInIgnoring]);
