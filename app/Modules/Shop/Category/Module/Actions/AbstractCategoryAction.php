<?php

declare(strict_types=1);

namespace Shop\Category\Module\Actions;

use Shop\Category\Module\Entities\Category;

abstract class AbstractCategoryAction extends AbstractAction
{
    public function __construct(
        public Category $category,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
