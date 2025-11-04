<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Project\Product\Module\Entities\ProjectProduct;

class ProductLinksResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $self = null,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'self' => $projectProduct->endpoint,
        ]);
    }
}
