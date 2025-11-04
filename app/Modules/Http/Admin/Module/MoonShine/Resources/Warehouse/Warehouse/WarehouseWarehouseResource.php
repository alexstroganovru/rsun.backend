<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Warehouse\Warehouse;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\WarehouseSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Warehouse\AbstractWarehouseResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Warehouse\Default\Module\Entities\Warehouse;

#[Icon('building-storefront')]
#[Group('admin.pages.warehouse.title', 'cube', translatable: true)]
#[Order(1)]
#[SkipMenu]
final class WarehouseWarehouseResource extends AbstractWarehouseResource
{
    public string $model = Warehouse::class;

    public SubgroupEnumContract|WarehouseSubgroupEnum $subgroup = WarehouseSubgroupEnum::DEFAULT;
}
