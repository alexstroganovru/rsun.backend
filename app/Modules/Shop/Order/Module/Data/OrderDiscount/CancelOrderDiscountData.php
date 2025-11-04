<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderDiscount;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CancelOrderDiscountData",
 *     required={"discountId"},
 *
 *    @OA\Property(property="discount_id", type="string", format="uuid"),
 * )
 */
final class CancelOrderDiscountData extends ApplyOrderDiscountData {}
