<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Crm\Client\Company;

use Default\Company\Module\Entities\Company;
use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\CrmSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Crm\Client\AbstractClientCrmResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;

#[Icon('building-office')]
#[Group('admin.pages.crm.title', 'user-group', translatable: true)]
#[Order(5)]
#[SkipMenu]
final class CompanyClientCrmResource extends AbstractClientCrmResource
{
    public string $model = Company::class;

    public SubgroupEnumContract|CrmSubgroupEnum $subgroup = CrmSubgroupEnum::CLIENT_COMPANY;
}
