<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateOrderProductData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="int", default=0),
 *    @OA\Property(property="basePrice", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="quantity", type="int", default=0),
 * )
 */
final class UpdateOrderProductData extends CreateOrderProductData {}
