<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketDiscount;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CancelBasketDiscountData",
 *    required={"discountId"},
 *
 *    @OA\Property(property="discountId", type="string", format="uuid"),
 * )
 */
final class CancelBasketDiscountData extends ApplyBasketDiscountData {}
