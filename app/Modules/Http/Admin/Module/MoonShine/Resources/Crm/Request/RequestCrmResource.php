<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Crm\Request;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\CrmSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Crm\AbstractCrmResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;

#[Icon('question-mark-circle')]
#[Group('admin.pages.crm.title', 'user-group', translatable: true)]
#[Order(2)]
#[SkipMenu]
final class RequestCrmResource extends AbstractCrmResource
{
    public ?string $model = null;

    public SubgroupEnumContract|CrmSubgroupEnum $subgroup = CrmSubgroupEnum::REQUEST;
}
