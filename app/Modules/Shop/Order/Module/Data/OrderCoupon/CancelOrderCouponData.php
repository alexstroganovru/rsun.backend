<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderCoupon;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CancelOrderCouponData",
 *    required={"couponId"},
 *
 *    @OA\Property(property="couponId", type="string", format="uuid"),
 * )
 */
final class CancelOrderCouponData extends ApplyOrderCouponData {}
