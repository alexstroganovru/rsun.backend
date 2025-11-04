<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order\Contact;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateOrderContactData",
 *
 *    @OA\Property(property="phone", type="string", nullable=true),
 *    @OA\Property(property="email", type="string", nullable=true),
 *    @OA\Property(property="firstname", type="string", nullable=true),
 *    @OA\Property(property="lastname", type="string", nullable=true),
 *    @OA\Property(property="data", nullable=true),
 * )
 */
class CreateOrderContactData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $phone = null,
        #[Nullable, Email]
        public readonly ?string $email = null,

        #[Nullable, StringType]
        public readonly ?string $firstname = null,
        #[Nullable, StringType]
        public readonly ?string $lastname = null,

        #[Nullable, ArrayType]
        public readonly ?array $data = null,
    ) {}
}
