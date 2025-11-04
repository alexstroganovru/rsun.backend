<?php

declare(strict_types=1);

namespace Default\User\Module\Data\User;

use Default\User\Module\Data\AbstractData;
use Default\User\Module\Enums\UserStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusUserData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/UserStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusUserData extends AbstractData
{
    public function __construct(
        #[Required, Enum(UserStatusEnum::class)]
        public readonly UserStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
