<?php

declare(strict_types=1);

namespace Shop\Category\Module\Services;

use Shop\Category\Module\Actions\ChangeStatusCategoryAction;
use Shop\Category\Module\Actions\DeleteCategoryAction;
use Shop\Category\Module\Actions\UpdateCategoryAction;
use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Repositories\Contracts\CategoryRepositoryContract;
use Shop\Category\Module\Services\Contracts\CategoryServiceContract;

final class CategoryService extends AbstractService implements CategoryServiceContract
{
    private Category $category;

    public function __construct(
        Category $category,
        private readonly CategoryRepositoryContract $repository,
    ) {
        $this->set($category);
    }

    public function get(): Category
    {
        return $this->category;
    }

    public function set(Category $category): self
    {
        $this->category = $this->repository->load($category);

        return $this;
    }

    public function refresh(): self
    {
        $this->category = $this->repository->fresh($this->category);

        return $this;
    }

    public function update(UpdateCategoryData $data, bool $refresh = false): self
    {
        (new UpdateCategoryAction($this->category, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteCategoryAction($this->category))->handle();
    }

    public function changeStatus(ChangeStatusCategoryData $data, bool $refresh = false): self
    {
        (new ChangeStatusCategoryAction($this->category, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
