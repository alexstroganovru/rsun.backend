<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Project\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ProjectStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ProjectStatusEnum"),
 * )
 */
final class ChangeStatusProjectLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ProjectStatusEnum::class)]
        public readonly ProjectStatusEnum $old_status,
        #[Required, Enum(ProjectStatusEnum::class)]
        public readonly ProjectStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
