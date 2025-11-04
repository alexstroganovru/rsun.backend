<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderCoupon;

use OpenApi\Annotations as OA;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="ApplyOrderCouponData",
 *    required={"couponId"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 * )
 */
class ApplyOrderCouponData extends AbstractData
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
