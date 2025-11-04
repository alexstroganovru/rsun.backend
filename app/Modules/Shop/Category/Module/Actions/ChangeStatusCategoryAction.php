<?php

declare(strict_types=1);

namespace Shop\Category\Module\Actions;

use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotChangeStatus;

final class ChangeStatusCategoryAction extends AbstractCategoryAction
{
    public function __construct(
        public Category $category,
        public ChangeStatusCategoryData $data
    ) {
        parent::__construct($category);
    }

    public function handle(): void
    {
        if ($this->category->{CategoryDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        match ($this->data->status) {
            CategoryStatusEnum::NEW => throw new CategoryNotChangeStatus('The category cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->category, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->category->{CategoryDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
