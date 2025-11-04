<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts\Shop;

use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;

interface AdminShopCategoryHttpServiceContract
{
    public function update(UpdateCategoryData $data): Category;

    public function delete(): void;
}
