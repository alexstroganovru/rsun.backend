<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Requests\Web\Basket\Coupon;

use Http\Project\Module\Http\Requests\Web\AbstractWebRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ApplyCouponBasketWebRequest",
 *    required={"code"},
 *
 *    @OA\Property(property="code", type="string", format="uuid"),
 * )
 */
final class ApplyCouponBasketWebRequest extends AbstractWebRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'uuid'],
        ];
    }
}
