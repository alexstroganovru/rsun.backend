<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Data\WarehouseProduct\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;
use Warehouse\Product\Module\Data\AbstractData;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;

/**
 * @OA\Schema(
 *    schema="UpdateWarehouseProductLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateWarehouseProductData"),
 * )
 */
final class UpdateWarehouseProductLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateWarehouseProductData $new_data,
    ) {}
}
