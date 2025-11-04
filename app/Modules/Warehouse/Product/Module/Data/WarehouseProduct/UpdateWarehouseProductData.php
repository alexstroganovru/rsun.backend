<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Data\WarehouseProduct;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateWarehouseProductData",
 *    required={"identifier"},
 *
 *    @OA\Property(property="identifier", type="string"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="price", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="quantity", type="int", default=0),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 * )
 */
final class UpdateWarehouseProductData extends CreateWarehouseProductData {}
