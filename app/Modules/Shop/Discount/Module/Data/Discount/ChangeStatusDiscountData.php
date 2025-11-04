<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Data\Discount;

use OpenApi\Annotations as OA;
use Shop\Discount\Module\Data\AbstractData;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusDiscountData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/DiscountStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusDiscountData extends AbstractData
{
    public function __construct(
        #[Required, Enum(DiscountStatusEnum::class)]
        public readonly DiscountStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
