<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenu\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectMenuLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ProjectMenuStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ProjectMenuStatusEnum"),
 * )
 */
final class ChangeStatusProjectMenuLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ProjectMenuStatusEnum::class)]
        public readonly ProjectMenuStatusEnum $old_status,
        #[Required, Enum(ProjectMenuStatusEnum::class)]
        public readonly ProjectMenuStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
