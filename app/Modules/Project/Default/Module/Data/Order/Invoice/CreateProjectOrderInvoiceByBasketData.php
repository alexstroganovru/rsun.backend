<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Order\Invoice;

use Arr;
use Http\Project\Module\Http\Requests\Web\Basket\CreateOrderBasketWebRequest;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Project\Default\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="CreateProjectOrderInvoiceByBasketData",
 *
 *    @OA\Property(property="type", ref="#/components/schemas/InvoiceTypeEnum"),
 * )
 */
final class CreateProjectOrderInvoiceByBasketData extends AbstractData
{
    public function __construct(
        #[Required, Enum(InvoiceTypeEnum::class)]
        public readonly InvoiceTypeEnum $type = InvoiceTypeEnum::CASH,
    ) {}

    public static function fromRequest(CreateOrderBasketWebRequest $request): self
    {
        $invoice = $request->get('invoice');

        return self::from([
            'type' => Arr::get($invoice, 'type') ?? InvoiceTypeEnum::default(), // $request->get('invoice.type', InvoiceTypeEnum::default()),
        ]);
    }
}
