<?php

declare(strict_types=1);

namespace Shop\Category\Module\Data\Category;

use OpenApi\Annotations as OA;
use Shop\Category\Module\Data\AbstractData;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusCategoryData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/CategoryStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusCategoryData extends AbstractData
{
    public function __construct(
        #[Required, Enum(CategoryStatusEnum::class)]
        public readonly CategoryStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
