<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Data\Brand;

use OpenApi\Annotations as OA;
use Shop\Brand\Module\Data\AbstractData;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusBrandData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/BrandStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusBrandData extends AbstractData
{
    public function __construct(
        #[Required, Enum(BrandStatusEnum::class)]
        public readonly BrandStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
