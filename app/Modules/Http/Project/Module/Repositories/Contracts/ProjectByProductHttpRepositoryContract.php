<?php

declare(strict_types=1);

namespace Http\Project\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Project\Product\Module\Entities\ProjectProduct;

interface ProjectByProductHttpRepositoryContract
{
    /**
     * @return Collection<ProjectProduct>
     */
    public function getSiblingListByProjectProduct(ProjectProduct $projectProduct): Collection;
}
