<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category;

use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryContentResponse",
 *
 *    @OA\Property(property="productList", ref="#/components/schemas/ComponentCategoryProductListResponse"),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 *
 * @property-read DataCollection<ComponentCategoryProductResponse> $productList
 */
class ComponentCategoryContentResponse extends AbstractPageComponentContentResponse
{
    public function __construct(
        public readonly ComponentCategoryProductListResponse $productList,

        public readonly ?string $template = null,
    ) {}
}
