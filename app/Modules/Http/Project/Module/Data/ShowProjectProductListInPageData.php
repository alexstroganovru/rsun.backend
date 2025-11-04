<?php

declare(strict_types=1);

namespace Http\Project\Module\Data;

final class ShowProjectProductListInPageData extends AbstractData
{
    public function __construct(
        public readonly ?int $perPage = null,
    ) {}
}
