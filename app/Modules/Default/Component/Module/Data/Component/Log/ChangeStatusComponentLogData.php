<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Component\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\ComponentStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ComponentStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ComponentStatusEnum"),
 * )
 */
final class ChangeStatusComponentLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ComponentStatusEnum::class)]
        public readonly ComponentStatusEnum $old_status,
        #[Required, Enum(ComponentStatusEnum::class)]
        public readonly ComponentStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
