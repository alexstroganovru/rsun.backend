<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Data\Discount\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Discount\Module\Data\AbstractData;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusDiscountLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/DiscountStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/DiscountStatusEnum"),
 * )
 */
final class ChangeStatusDiscountLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(DiscountStatusEnum::class)]
        public readonly DiscountStatusEnum $old_status,
        #[Required, Enum(DiscountStatusEnum::class)]
        public readonly DiscountStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
