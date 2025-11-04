<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Data\Brand\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Brand\Module\Data\AbstractData;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusBrandLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/BrandStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/BrandStatusEnum"),
 * )
 */
final class ChangeStatusBrandLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(BrandStatusEnum::class)]
        public readonly BrandStatusEnum $old_status,
        #[Required, Enum(BrandStatusEnum::class)]
        public readonly BrandStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
