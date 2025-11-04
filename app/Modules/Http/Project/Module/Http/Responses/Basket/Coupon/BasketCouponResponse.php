<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Coupon;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketCoupon;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="BasketCouponResponse",
 *
 *    @OA\Property(property="type", type="string", default="basket_coupon"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/BasketCouponAttributesResponse"),
 * )
 */
class BasketCouponResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(BasketCouponAttributesResponse::class)]
        public readonly BasketCouponAttributesResponse $attributes,
    ) {}

    public static function fromEntity(BasketCoupon $basketCoupon): self
    {
        return self::from([
            'id' => $basketCoupon->getCouponId(),
            'type' => $basketCoupon->getMorphClass(),
            'attributes' => BasketCouponAttributesResponse::fromEntity($basketCoupon),
        ]);
    }
}
