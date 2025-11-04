<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Data\Warehouse;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateWarehouseData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 * )
 */
final class UpdateWarehouseData extends CreateWarehouseData {}
