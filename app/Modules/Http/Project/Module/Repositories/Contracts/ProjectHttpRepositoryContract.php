<?php

declare(strict_types=1);

namespace Http\Project\Module\Repositories\Contracts;

use Default\Page\Module\Entities\Page;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Entities\ProjectProduct;

interface ProjectHttpRepositoryContract
{
    public function getIndexPage(Project $project): Page;

    public function getErrorPage(Project $project): Page;

    public function getPage(Project $project, string $endpoint): Page|ProjectProduct;

    // ---

    public function byPage(): ProjectByPageHttpRepositoryContract;

    public function byProduct(): ProjectByProductHttpRepositoryContract;
}
