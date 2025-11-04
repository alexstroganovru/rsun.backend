<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories\Contracts;

use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Data\Project\CreateProjectData;
use Project\Default\Module\Data\Project\UpdateProjectData;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;

interface ProjectRepositoryContract
{
    public function menu(): ProjectMenuRepositoryContract;

    public function page(): ProjectPageRepositoryContract;

    public function product(): ProjectProductRepositoryContract;

    public function basket(): ProjectBasketRepositoryContract;

    public function order(): ProjectOrderRepositoryContract;

    // ---

    public function existsById(string $projectId): bool;

    public function findById(string $projectId): Project;

    public function load(Project $project, string|array $relationship = []): Project;

    public function fresh(Project $project): Project;

    public function create(CreateProjectData $data): Project;

    public function update(Project $project, UpdateProjectData $data): void;

    public function delete(Project $project): void;

    public function changeStatus(Project $project, ChangeStatusProjectData $data): void;
}
