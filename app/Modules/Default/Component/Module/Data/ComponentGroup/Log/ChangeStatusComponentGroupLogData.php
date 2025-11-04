<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\ComponentGroup\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentGroupLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ComponentGroupStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ComponentGroupStatusEnum"),
 * )
 */
final class ChangeStatusComponentGroupLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ComponentGroupStatusEnum::class)]
        public readonly ComponentGroupStatusEnum $old_status,
        #[Required, Enum(ComponentGroupStatusEnum::class)]
        public readonly ComponentGroupStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
