<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Coupon;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketCoupon;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="BasketCouponListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/BasketCouponResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<BasketCouponResponse> $data
 */
class BasketCouponListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(BasketCouponResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $couponList): self
    {
        return self::from([
            'data' => BasketCouponResponse::collect(
                $couponList
                    ->map(static fn (BasketCoupon $basketCoupon) => BasketCouponResponse::fromEntity($basketCoupon)),
                DataCollection::class
            ),
            'count' => $couponList->count(),
        ]);
    }
}
