<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category\Flag;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="ComponentCategoryProductFlagListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/ComponentCategoryProductFlagResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 *  )
 *
 * @property-read DataCollection<ComponentCategoryProductFlagResponse> $data
 */
class ComponentCategoryProductFlagListResponse extends AbstractResponse
{
    public function __construct(
        public readonly DataCollection $data,
        public readonly int $count = 0,
    ) {}
}
