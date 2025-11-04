<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketProduct;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="BasketCouponListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/BasketProductResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 *     @OA\Property(property="quantity", type="int", default=0),
 * )
 *
 * @property-read DataCollection<BasketProductResponse> $data
 */
class BasketProductListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(BasketProductResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
        #[Required, IntegerType]
        public readonly int $quantity = 0,
    ) {}

    public static function fromCollection(Collection $productList): self
    {
        return self::from([
            'data' => BasketProductResponse::collect(
                $productList
                    ->map(static fn (BasketProduct $basketProduct) => BasketProductResponse::fromEntity($basketProduct)),
                DataCollection::class
            ),
            'count' => $productList->count(),
            'quantity' => $productList->sum(static fn (BasketProduct $basketProduct) => $basketProduct->quantity),
        ]);
    }
}
