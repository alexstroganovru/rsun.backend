<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Discount;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderDiscount;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="OrderDiscountListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/OrderDiscountResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<OrderDiscountResponse> $data
 */
class OrderDiscountListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(OrderDiscountResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $discountList): self
    {
        return self::from([
            'data' => OrderDiscountResponse::collect(
                $discountList
                    ->map(static fn (OrderDiscount $orderDiscount) => OrderDiscountResponse::fromEntity($orderDiscount)),
                DataCollection::class
            ),
            'count' => $discountList->count(),
        ]);
    }
}
