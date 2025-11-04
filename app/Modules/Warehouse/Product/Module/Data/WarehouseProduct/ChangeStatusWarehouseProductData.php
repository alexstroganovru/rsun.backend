<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Data\WarehouseProduct;

use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Warehouse\Product\Module\Data\AbstractData;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;

/**
 * @OA\Schema(
 *    schema="ChangeStatusWarehouseProductData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/WarehouseProductStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusWarehouseProductData extends AbstractData
{
    public function __construct(
        #[Required, Enum(WarehouseProductStatusEnum::class)]
        public readonly WarehouseProductStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
