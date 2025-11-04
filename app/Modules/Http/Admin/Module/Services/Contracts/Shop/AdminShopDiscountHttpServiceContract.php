<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts\Shop;

use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;

interface AdminShopDiscountHttpServiceContract
{
    public function update(UpdateDiscountData $data): Discount;

    public function delete(): void;
}
