<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Data\Warehouse;

use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Warehouse\Default\Module\Data\AbstractData;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;

/**
 * @OA\Schema(
 *    schema="ChangeStatusWarehouseData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/WarehouseStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusWarehouseData extends AbstractData
{
    public function __construct(
        #[Required, Enum(WarehouseStatusEnum::class)]
        public readonly WarehouseStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
