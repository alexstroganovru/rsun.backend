<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketCoupon;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CancelBasketCouponData",
 *    required={"couponId"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 * )
 */
final class CancelBasketCouponData extends ApplyBasketCouponData {}
