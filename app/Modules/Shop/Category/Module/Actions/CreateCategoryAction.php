<?php

declare(strict_types=1);

namespace Shop\Category\Module\Actions;

use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Entities\Category;

final class CreateCategoryAction extends AbstractAction
{
    public function __construct(public CreateCategoryData $data)
    {
        parent::__construct();
    }

    public function handle(): Category
    {
        return $this->repository->create($this->data);
    }
}
