<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Basket\Coupon;

use Http\Project\Module\Http\Requests\Web\Basket\Coupon\CancelCouponBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;

/**
 * @OA\Schema(
 *    schema="CancelProjectBasketCouponData",
 *    required={"couponId"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 * )
 */
final class CancelProjectBasketCouponData extends AbstractData
{
    public function __construct(
        public readonly string $couponId,
    ) {}

    public static function fromRequest(CancelCouponBasketWebRequest $request): self
    {
        return self::from([
            'couponId' => $request->get('couponId'),
        ]);
    }
}
