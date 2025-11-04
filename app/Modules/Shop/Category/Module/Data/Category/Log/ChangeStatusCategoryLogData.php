<?php

declare(strict_types=1);

namespace Shop\Category\Module\Data\Category\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Category\Module\Data\AbstractData;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusCategoryLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/CategoryStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/CategoryStatusEnum"),
 * )
 */
final class ChangeStatusCategoryLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(CategoryStatusEnum::class)]
        public readonly CategoryStatusEnum $old_status,
        #[Required, Enum(CategoryStatusEnum::class)]
        public readonly CategoryStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
