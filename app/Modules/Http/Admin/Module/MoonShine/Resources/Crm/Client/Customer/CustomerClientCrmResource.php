<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Crm\Client\Customer;

use Default\User\Module\Entities\User;
use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\CrmSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Crm\Client\AbstractClientCrmResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;

#[Icon('users')]
#[Group('admin.pages.crm.title', 'user-group', translatable: true)]
#[Order(4)]
#[SkipMenu]
final class CustomerClientCrmResource extends AbstractClientCrmResource
{
    public string $model = User::class;

    public SubgroupEnumContract|CrmSubgroupEnum $subgroup = CrmSubgroupEnum::CLIENT_CUSTOMER;
}
