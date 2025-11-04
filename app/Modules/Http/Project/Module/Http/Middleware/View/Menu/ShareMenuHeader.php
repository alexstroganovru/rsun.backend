<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware\View\Menu;

final class ShareMenuHeader extends AbstractShareMenu
{
    public string $variableName = 'headerMenu';

    public string $slug = 'header';
}
