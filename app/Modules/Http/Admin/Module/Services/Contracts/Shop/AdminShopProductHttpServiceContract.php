<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts\Shop;

use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Entities\Product;

interface AdminShopProductHttpServiceContract
{
    public function update(UpdateProductData $data): Product;

    public function delete(): void;
}
