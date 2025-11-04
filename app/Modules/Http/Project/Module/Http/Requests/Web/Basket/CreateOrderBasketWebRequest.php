<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Requests\Web\Basket;

use Http\Project\Module\Http\Requests\Web\AbstractWebRequest;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;

/**
 * @OA\Schema(
 *    schema="CreateOrderBasketWebRequest",
 *    required={"contact","contact.phone"},
 *
 *    @OA\Property(property="type", type="integer", enum={0,1}),
 *    @OA\Property(property="contact", type="object"),
 *    @OA\Property(property="contact.phone", type="string"),
 *    @OA\Property(property="contact.email", type="string", nullable=true),
 *    @OA\Property(property="contact.name", type="string", nullable=true),
 *    @OA\Property(property="contact.lastname", type="string", nullable=true),
 *    @OA\Property(property="contact.selfEmployed", type="string", default=false),
 *    @OA\Property(property="company", type="object", nullable=true),
 *    @OA\Property(property="company.inn", type="string"),
 *    @OA\Property(property="company.ogrn", type="string", nullable=true),
 *    @OA\Property(property="company.address", type="string", nullable=true),
 *    @OA\Property(property="invoice", type="object"),
 *    @OA\Property(property="invoice.type", ref="#/components/schemas/InvoiceTypeEnum"),
 * )
 */
final class CreateOrderBasketWebRequest extends AbstractWebRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', 'integer', 'in:0,1'],

            'contact' => ['required', 'array'],
            'contact.phone' => ['required', 'string'],
            'contact.email' => ['nullable', 'string', 'email'],
            'contact.firstname' => ['nullable', 'string', 'min:5'],
            'contact.lastname' => ['nullable', 'string', 'min:5'],
            'contact.selfEmployed' => ['requiredIf:type,0', 'boolean'],

            'company' => ['requiredIf:type,1', 'array'],
            'company.inn' => ['requiredIf:type,1', 'integer', 'digits_between:10,11'],
            'company.ogrn' => ['nullable', 'integer', 'digits_between:13,15'],
            'company.address' => ['nullable', 'string'],

            'invoice' => ['nullable', 'array'],
            'invoice.type' => ['nullable', Rule::enum(InvoiceTypeEnum::class)],
        ];
    }
}
