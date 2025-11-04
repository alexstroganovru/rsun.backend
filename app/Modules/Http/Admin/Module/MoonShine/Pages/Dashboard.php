<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages;

use MoonShine\Laravel\Pages\Dashboard as BaseDashboard;
use MoonShine\MenuManager\Attributes\SkipMenu;

#[SkipMenu]
final class Dashboard extends BaseDashboard
{
    public function getTitle(): string
    {
        return __('admin.pages.dashboard.title');
    }
}
