<?php

declare(strict_types=1);

namespace App\View\Components\SeoMeta;

use App\Data\AbstractData;

final class SeoMetaData extends AbstractData
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?string $keywords = null,
    ) {}
}
