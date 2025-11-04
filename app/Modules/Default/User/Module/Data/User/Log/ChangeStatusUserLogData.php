<?php

declare(strict_types=1);

namespace Default\User\Module\Data\User\Log;

use App\Data\Contracts\LogDataContract;
use Default\User\Module\Data\AbstractData;
use Default\User\Module\Enums\UserStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusUserLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/UserStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/UserStatusEnum"),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusUserLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(UserStatusEnum::class)]
        public readonly UserStatusEnum $old_status,
        #[Required, Enum(UserStatusEnum::class)]
        public readonly UserStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
