<?php

declare(strict_types=1);

namespace Project\Product\Module\Data\ProjectProduct;

use OpenApi\Annotations as OA;
use Project\Product\Module\Data\AbstractData;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectProductData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ProjectProductStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusProjectProductData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ProjectProductStatusEnum::class)]
        public readonly ProjectProductStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
