<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Data\Warehouse\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;
use Warehouse\Default\Module\Data\AbstractData;
use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;

/**
 * @OA\Schema(
 *    schema="UpdateWarehouseLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateWarehouseData"),
 * )
 */
final class UpdateWarehouseLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateWarehouseData $new_data,
    ) {}
}
