<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts\Shop;

use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;

interface AdminShopBrandHttpServiceContract
{
    public function update(UpdateBrandData $data): Brand;

    public function delete(): void;
}
