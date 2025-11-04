<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderProduct;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="OrderProductListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/OrderProductResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 *     @OA\Property(property="quantity", type="int", default=0),
 * )
 *
 * @property-read DataCollection<OrderProductResponse> $data
 */
class OrderProductListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(OrderProductResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
        #[Required, IntegerType]
        public readonly int $quantity = 0,
    ) {}

    public static function fromCollection(Collection $productList): self
    {
        return self::from([
            'data' => OrderProductResponse::collect(
                $productList
                    ->map(static fn (OrderProduct $orderProduct) => OrderProductResponse::fromEntity($orderProduct)),
                DataCollection::class
            ),
            'count' => $productList->count(),
            'quantity' => $productList->sum(static fn (OrderProduct $orderProduct) => $orderProduct->quantity),
        ]);
    }
}
