<?php

declare(strict_types=1);

use Project\Default\Module\Services\ProjectManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project');

beforeEach(function (): void {
    $this->projectEntity = createProject();
    $this->orderEntity = createProjectOrder($this->projectEntity);

    $this->projectOrderService = ProjectManager::service($this->projectEntity)->order($this->orderEntity);
});

test('successfully project order', function (): void {})
    ->skip('Not implemented yet');
