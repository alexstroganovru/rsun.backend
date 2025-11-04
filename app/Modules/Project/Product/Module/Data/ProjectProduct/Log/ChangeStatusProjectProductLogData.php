<?php

declare(strict_types=1);

namespace Project\Product\Module\Data\ProjectProduct\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Product\Module\Data\AbstractData;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectProductLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ProjectProductStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ProjectProductStatusEnum"),
 * )
 */
final class ChangeStatusProjectProductLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ProjectProductStatusEnum::class)]
        public readonly ProjectProductStatusEnum $old_status,
        #[Required, Enum(ProjectProductStatusEnum::class)]
        public readonly ProjectProductStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
