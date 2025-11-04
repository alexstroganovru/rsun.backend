<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories\Contracts\Config;

use Default\Url\Module\Entities\Contracts\HasUrl;
use Project\Default\Module\Entities\Project;

interface ProjectUrlRepositoryContract
{
    public function existsById(Project $project, string $modelId, ?string $modelType = null): bool;

    public function findById(Project $project, string $modelId, ?string $modelType = null): HasUrl;

    public function findByPath(Project $project, string $path): HasUrl;
}
