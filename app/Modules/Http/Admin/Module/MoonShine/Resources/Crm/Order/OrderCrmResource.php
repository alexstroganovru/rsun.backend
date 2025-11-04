<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Crm\Order;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\CrmSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Crm\AbstractCrmResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;

#[Icon('shopping-cart')]
#[Group('admin.pages.crm.title', 'user-group', translatable: true)]
#[Order(1)]
#[SkipMenu]
final class OrderCrmResource extends AbstractCrmResource
{
    public string $model = Order::class;

    public SubgroupEnumContract|CrmSubgroupEnum $subgroup = CrmSubgroupEnum::ORDER;
}
