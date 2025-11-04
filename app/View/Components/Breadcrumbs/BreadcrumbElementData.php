<?php

declare(strict_types=1);

namespace App\View\Components\Breadcrumbs;

use App\Data\AbstractData;

final class BreadcrumbElementData extends AbstractData
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $href = null,
    ) {}
}
