<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product\Extended;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="BasketExtendedProductListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/BasketExtendedProductResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<BasketExtendedProductResponse> $data
 */
class BasketExtendedProductListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(BasketExtendedProductResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $projectProductList): self
    {
        return new self(
            data: BasketExtendedProductResponse::collect(
                $projectProductList
                    ->map(static fn (ProjectProduct $projectProduct) => BasketExtendedProductResponse::fromEntity($projectProduct)),
                DataCollection::class
            ),
            count: $projectProductList->count()
        );
    }
}
