<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Contact;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderContact;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderContactResponse",
 *
 *    @OA\Property(property="phone", type="string", nullable=true),
 *    @OA\Property(property="email", type="string", nullable=true),
 *    @OA\Property(property="name", type="string", nullable=true),
 *    @OA\Property(property="lastname", type="string", nullable=true),
 *    @OA\Property(property="data", type="object", nullable=true),
 * )
 */
class OrderContactResponse extends AbstractResponse
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $phone = null,
        #[Nullable, StringType]
        public readonly ?string $email = null,

        #[Nullable, StringType]
        public readonly ?string $name = null,
        #[Nullable, StringType]
        public readonly ?string $lastname = null,

        #[Nullable, ArrayType]
        public readonly ?array $data = null,
    ) {}

    public static function fromEntity(OrderContact $orderContact): self
    {
        return self::from([
            'phone' => $orderContact->phone,
            'email' => $orderContact->email,

            'name' => $orderContact->name,
            'lastname' => $orderContact->lastname,

            'data' => $orderContact->data,
        ]);
    }
}
