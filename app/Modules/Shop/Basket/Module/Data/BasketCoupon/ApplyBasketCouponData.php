<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketCoupon;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Shop\Coupon\Module\Entities\Coupon;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="ApplyBasketCouponData",
 *    required={"couponId"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 * )
 */
class ApplyBasketCouponData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $couponId,
    ) {}

    public static function fromEntity(Coupon $coupon): self
    {
        return self::from([
            'couponId' => $coupon->getKey(),
        ]);
    }
}
