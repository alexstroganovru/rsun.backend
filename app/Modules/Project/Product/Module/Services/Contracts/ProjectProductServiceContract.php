<?php

declare(strict_types=1);

namespace Project\Product\Module\Services\Contracts;

use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;

interface ProjectProductServiceContract
{
    public function get(): ProjectProduct;

    public function set(ProjectProduct $projectProduct): self;

    public function refresh(): self;

    public function update(UpdateProjectProductData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusProjectProductData $data, bool $refresh = false): self;
}
