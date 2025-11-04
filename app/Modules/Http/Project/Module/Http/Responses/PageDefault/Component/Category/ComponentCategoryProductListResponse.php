<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="ComponentCategoryProductListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/ComponentCategoryProductResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read  DataCollection<ComponentCategoryProductResponse> $data
 */
class ComponentCategoryProductListResponse extends AbstractResponse
{
    public function __construct(
        public readonly DataCollection $data,
        public readonly int $count = 0,
    ) {}
}
