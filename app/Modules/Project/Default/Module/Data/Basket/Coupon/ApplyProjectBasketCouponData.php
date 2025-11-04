<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Basket\Coupon;

use Http\Project\Module\Http\Requests\Web\Basket\Coupon\ApplyCouponBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;

/**
 * @OA\Schema(
 *    schema="CancelProjectBasketCouponData",
 *    required={"code"},
 *
 *    @OA\Property(property="code", type="string"),
 * )
 */
final class ApplyProjectBasketCouponData extends AbstractData
{
    public function __construct(
        public readonly string $code,
    ) {}

    public static function fromRequest(ApplyCouponBasketWebRequest $request): self
    {
        return self::from([
            'code' => $request->get('code'),
        ]);
    }
}
