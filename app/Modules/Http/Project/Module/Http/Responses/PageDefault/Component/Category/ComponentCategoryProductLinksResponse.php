<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryProductLinksResponse",
 *
 *    @OA\Property(property="self", type="string"),
 * )
 */
class ComponentCategoryProductLinksResponse extends AbstractResponse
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
