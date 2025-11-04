<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Coupon;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketCoupon;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="BasketCouponAttributesResponse",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
class BasketCouponAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue,
    ) {}

    public static function fromEntity(BasketCoupon $basketCoupon): self
    {
        return self::from([
            'title' => $basketCoupon->title,
            'appliedValue' => $basketCoupon->applied_value,
        ]);
    }
}
