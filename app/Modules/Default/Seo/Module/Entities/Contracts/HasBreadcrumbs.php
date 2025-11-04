<?php

declare(strict_types=1);

namespace Default\Seo\Module\Entities\Contracts;

interface HasBreadcrumbs
{
    public function breadcrumbs();

    public function getBreadcrumbsCache(): bool;

    public function clearBreadcrumbsCache(): bool;
}
