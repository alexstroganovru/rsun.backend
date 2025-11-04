<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderCoupon;

use OpenApi\Annotations as OA;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateOrderCouponData",
 *    required={"couponId", "title", "appliedValue"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
final class CreateOrderCouponData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $couponId,
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue = 0,
    ) {}

    public static function fromEntity(Coupon $coupon): self
    {
        return self::from([
            'couponId' => $coupon->getKey(),

            'title' => $coupon->title,
            'appliedValue' => $coupon->type === DiscountTypeEnum::FIXED_AMOUNT ? $coupon->value : 0,
        ]);
    }
}
