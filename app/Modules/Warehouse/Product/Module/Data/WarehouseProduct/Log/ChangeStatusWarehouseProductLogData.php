<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Data\WarehouseProduct\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;
use Warehouse\Product\Module\Data\AbstractData;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;

/**
 * @OA\Schema(
 *    schema="ChangeStatusWarehouseProductLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/WarehouseProductStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/WarehouseProductStatusEnum"),
 * )
 */
final class ChangeStatusWarehouseProductLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(WarehouseProductStatusEnum::class)]
        public readonly WarehouseProductStatusEnum $old_status,
        #[Required, Enum(WarehouseProductStatusEnum::class)]
        public readonly WarehouseProductStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
