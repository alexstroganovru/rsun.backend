<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Data\Warehouse\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;
use Warehouse\Default\Module\Data\AbstractData;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;

/**
 * @OA\Schema(
 *    schema="ChangeStatusWarehouseLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/WarehouseStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/WarehouseStatusEnum"),
 * )
 */
final class ChangeStatusWarehouseLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(WarehouseStatusEnum::class)]
        public readonly WarehouseStatusEnum $old_status,
        #[Required, Enum(WarehouseStatusEnum::class)]
        public readonly WarehouseStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
