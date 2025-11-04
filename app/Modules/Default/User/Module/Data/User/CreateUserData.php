<?php

declare(strict_types=1);

namespace Default\User\Module\Data\User;

use Default\User\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateUserData",
 *
 *    @OA\Property(property="phone", type="string", nullable=true),
 *    @OA\Property(property="email", type="string", nullable=true),
 *    @OA\Property(property="firstname", type="string", nullable=true),
 *    @OA\Property(property="middlename", type="string", nullable=true),
 *    @OA\Property(property="lastname", type="string", nullable=true),
 * )
 */
class CreateUserData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $phone = null,
        #[Nullable, StringType]
        public readonly ?string $email = null,

        #[Nullable, StringType]
        public readonly ?string $firstname = null,
        #[Nullable, StringType]
        public readonly ?string $middlename = null,
        #[Nullable, StringType]
        public readonly ?string $lastname = null,
    ) {}
}
