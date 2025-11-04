<?php

declare(strict_types=1);

namespace App\View\Components\Breadcrumbs;

use App\Data\AbstractData;
use Spatie\LaravelData\DataCollection;

/**
 * @property-read DataCollection<BreadcrumbElementData> $breadcrumbs
 * @property-read string|null $previousLink
 */
final class BreadcrumbData extends AbstractData
{
    public function __construct(
        public readonly DataCollection $breadcrumbs,
        public readonly ?string $previousLink = null,
    ) {}
}
