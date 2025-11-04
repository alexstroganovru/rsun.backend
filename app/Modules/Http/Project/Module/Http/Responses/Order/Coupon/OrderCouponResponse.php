<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Coupon;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderCoupon;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="OrderCouponResponse",
 *
 *    @OA\Property(property="type", type="string", default="order_coupon"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/OrderCouponAttributesResponse"),
 * )
 */
class OrderCouponResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(OrderCouponAttributesResponse::class)]
        public readonly OrderCouponAttributesResponse $attributes,
    ) {}

    public static function fromEntity(OrderCoupon $orderCoupon): self
    {
        return self::from([
            'id' => $orderCoupon->getCouponId(),
            'type' => $orderCoupon->getMorphClass(),
            'attributes' => OrderCouponAttributesResponse::fromEntity($orderCoupon),
        ]);
    }
}
