<?php

declare(strict_types=1);

namespace Shop\Category\Module\Actions;

use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;

final class UpdateCategoryAction extends AbstractCategoryAction
{
    public function __construct(
        public Category $category,
        public UpdateCategoryData $data
    ) {
        parent::__construct($category);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->category, $this->data);
    }
}
