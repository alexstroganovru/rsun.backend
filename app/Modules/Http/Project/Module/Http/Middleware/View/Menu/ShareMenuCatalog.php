<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware\View\Menu;

final class ShareMenuCatalog extends AbstractShareMenu
{
    public string $variableName = 'catalogMenu';

    public string $slug = 'catalog';
}
