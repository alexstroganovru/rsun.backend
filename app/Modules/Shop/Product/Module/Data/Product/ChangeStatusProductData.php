<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product;

use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProductData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ProductStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusProductData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ProductStatusEnum::class)]
        public readonly ProductStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
