<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages;

use MoonShine\Laravel\Pages\Page;
use MoonShine\MenuManager\Attributes\SkipMenu;

#[SkipMenu]
class ShopPage extends Page
{
    public function getTitle(): string
    {
        return __('admin.pages.shop.title');
    }

    public function getBreadcrumbs(): array
    {
        return [
            '#' => $this->getTitle(),
        ];
    }

    protected function components(): iterable
    {
        return [];
    }
}
