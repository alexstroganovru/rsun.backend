<?php

declare(strict_types=1);

use Project\Default\Module\Services\ProjectManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project');

beforeEach(function (): void {
    $this->projectEntity = createProject();
    $this->basketEntity = createProjectBasket($this->projectEntity);

    $this->projectBasketService = ProjectManager::service($this->projectEntity)->basket($this->basketEntity);
});

test('successfully project basket', function (): void {})
    ->skip('[temporary] since this class uses BasketService and it already has tests');
