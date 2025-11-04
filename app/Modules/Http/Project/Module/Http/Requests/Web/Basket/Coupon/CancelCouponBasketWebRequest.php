<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Requests\Web\Basket\Coupon;

use Http\Project\Module\Http\Requests\Web\AbstractWebRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CancelCouponBasketWebRequest",
 *    required={"couponId"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 * )
 */
final class CancelCouponBasketWebRequest extends AbstractWebRequest
{
    public function rules(): array
    {
        return [
            'couponId' => ['required', 'uuid'],
        ];
    }
}
