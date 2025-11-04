<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Setting\Base;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\SettingSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Setting\AbstractSettingResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;

#[Icon('archive-box')]
#[Group('admin.pages.setting.title', 'wrench-screwdriver', translatable: true)]
#[Order(1)]
#[SkipMenu]
final class BaseSettingResource extends AbstractSettingResource
{
    public SubgroupEnumContract|SettingSubgroupEnum $subgroup = SettingSubgroupEnum::DEFAULT;
}
