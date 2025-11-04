<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Coupon;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderCoupon;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="OrderCouponListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/OrderCouponResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<OrderCouponResponse> $data
 */
class OrderCouponListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(OrderCouponResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $couponList): self
    {
        return self::from([
            'data' => OrderCouponResponse::collect(
                $couponList
                    ->map(static fn (OrderCoupon $orderCoupon) => OrderCouponResponse::fromEntity($orderCoupon)),
                DataCollection::class
            ),
            'count' => $couponList->count(),
        ]);
    }
}
