<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenuElement\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectMenuElementLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ProjectMenuElementStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ProjectMenuElementStatusEnum"),
 * )
 */
final class ChangeStatusProjectMenuElementLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ProjectMenuElementStatusEnum::class)]
        public readonly ProjectMenuElementStatusEnum $old_status,
        #[Required, Enum(ProjectMenuElementStatusEnum::class)]
        public readonly ProjectMenuElementStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
