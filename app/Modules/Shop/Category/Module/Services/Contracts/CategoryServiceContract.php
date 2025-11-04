<?php

declare(strict_types=1);

namespace Shop\Category\Module\Services\Contracts;

use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;

interface CategoryServiceContract
{
    public function get(): Category;

    public function set(Category $category): self;

    public function refresh(): self;

    public function update(UpdateCategoryData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusCategoryData $data, bool $refresh = false): self;
}
