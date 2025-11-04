<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories\Contracts;

use Default\Page\Module\Entities\Page;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Contracts\Config\ProjectUrlRepositoryContract;

interface ProjectPageRepositoryContract
{
    public function realPage(): PageRepositoryContract;

    public function url(): ProjectUrlRepositoryContract;

    // ---

    public function existsById(Project $project, string $pageId): bool;

    public function existsByPath(Project $project, string $path): bool;

    public function findById(Project $project, string $pageId): Page;

    public function findByPath(Project $project, string $path): Page;

    public function load(Project $project, Page $page, string|array $relationship = []): Page;

    public function fresh(Project $project, Page $page): Page;

    public function attachToProject(Project $project, Page $page): void;

    public function attachToIndex(Project $project, Page $page): void;

    public function attachToError(Project $project, Page $page): void;
}
