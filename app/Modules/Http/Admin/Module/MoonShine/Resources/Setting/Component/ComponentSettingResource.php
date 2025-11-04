<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Setting\Component;

use Default\Component\Module\Entities\Component;
use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\SettingSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Setting\AbstractSettingResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;

#[Icon('window')]
#[Group('admin.pages.setting.title', 'wrench-screwdriver', translatable: true)]
#[Order(3)]
#[SkipMenu]
final class ComponentSettingResource extends AbstractSettingResource
{
    public string $model = Component::class;

    public SubgroupEnumContract|SettingSubgroupEnum $subgroup = SettingSubgroupEnum::COMPONENT;
}
