<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Warehouse\Product;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\WarehouseSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Warehouse\AbstractWarehouseResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Warehouse\Product\Module\Entities\WarehouseProduct;

#[Icon('archive-box')]
#[Group('admin.pages.warehouse.title', 'cube', translatable: true)]
#[Order(2)]
#[SkipMenu]
final class ProductWarehouseResource extends AbstractWarehouseResource
{
    public string $model = WarehouseProduct::class;

    public SubgroupEnumContract|WarehouseSubgroupEnum $subgroup = WarehouseSubgroupEnum::PRODUCT;
}
