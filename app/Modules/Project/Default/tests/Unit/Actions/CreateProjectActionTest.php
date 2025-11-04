<?php

declare(strict_types=1);

use Project\Default\Module\Actions\Project\CreateProjectAction;
use Project\Default\Module\Data\Project\CreateProjectData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project');

test('successfully create new project', function (): void {
    $data = CreateProjectData::from(makeProjectData());

    $project = (new CreateProjectAction($data))->handle();

    expect($project->title)->toBe($data->title)
        ->and($project->domain)->toBe($data->domain)
        ->and($project->ssl)->toBe($data->ssl);
});
