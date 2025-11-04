<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Coupon;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderCoupon;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderCouponAttributesResponse",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
class OrderCouponAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue,
    ) {}

    public static function fromEntity(OrderCoupon $orderCoupon): self
    {
        return self::from([
            'title' => $orderCoupon->title,
            'appliedValue' => $orderCoupon->applied_value,
        ]);
    }
}
