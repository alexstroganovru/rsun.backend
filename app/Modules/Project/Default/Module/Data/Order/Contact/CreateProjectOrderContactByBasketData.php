<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Order\Contact;

use Arr;
use Http\Project\Module\Http\Requests\Web\Basket\CreateOrderBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;

/**
 * @OA\Schema(
 *    schema="CreateProjectOrderContactByBasketData",
 *    required={"phone"},
 *
 *    @OA\Property(property="phone", type="string"),
 *    @OA\Property(property="email", type="string", nullable=true),
 *    @OA\Property(property="firstname", type="string", nullable=true),
 *    @OA\Property(property="lastname", type="string", nullable=true),
 *    @OA\Property(property="selfEmployed", type="boolean", nullable=true),
 * )
 */
final class CreateProjectOrderContactByBasketData extends AbstractData
{
    public function __construct(
        public readonly string $phone,
        public readonly ?string $email = null,

        public readonly ?string $firstname = null,
        public readonly ?string $lastname = null,

        public readonly bool $selfEmployed = false,
    ) {}

    public static function fromRequest(CreateOrderBasketWebRequest $request): self
    {
        $contact = $request->get('contact');

        return self::from([
            'phone' => Arr::get($contact, 'phone'), // $request->get('contact.phone'),
            'email' => Arr::get($contact, 'email'), // $request->get('contact.email'),

            'firstname' => Arr::get($contact, 'firstname'), // $request->get('contact.firstname'),
            'lastname' => Arr::get($contact, 'lastname'), // $request->get('contact.lastname'),

            'selfEmployed' => Arr::get($contact, 'selfEmployed', false), // $request->boolean('contact.selfEmployed'),
        ]);
    }
}
