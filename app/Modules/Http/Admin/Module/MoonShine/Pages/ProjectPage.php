<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages;

use MoonShine\Laravel\Pages\Page;
use MoonShine\MenuManager\Attributes\SkipMenu;

#[SkipMenu]
class ProjectPage extends Page
{
    public function getTitle(): string
    {
        return __('admin.pages.project.title');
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
