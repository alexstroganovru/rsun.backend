<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Order;

use Http\Project\Module\Http\Requests\Web\Basket\CreateOrderBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Project\Default\Module\Data\Order\Contact\CreateProjectOrderCompanyByBasketData;
use Project\Default\Module\Data\Order\Contact\CreateProjectOrderContactByBasketData;
use Project\Default\Module\Data\Order\Invoice\CreateProjectOrderInvoiceByBasketData;

/**
 * @OA\Schema(
 *    schema="CreateProjectOrderByBasketData",
 *    required={"contact", "invoice"},
 *
 *    @OA\Property(property="contact", ref="#/components/schemas/CreateProjectOrderContactByBasketData"),
 *    @OA\Property(property="company", ref="#/components/schemas/CreateProjectOrderCompanyByBasketData"),
 *    @OA\Property(property="contact", ref="#/components/schemas/CreateProjectOrderInvoiceByBasketData"),
 * )
 */
final class CreateProjectOrderByBasketData extends AbstractData
{
    public function __construct(
        public readonly CreateProjectOrderContactByBasketData $contact,
        public readonly CreateProjectOrderInvoiceByBasketData $invoice,
        public readonly ?CreateProjectOrderCompanyByBasketData $company = null,
    ) {}

    public static function fromRequest(CreateOrderBasketWebRequest $request): self
    {
        return self::from([
            'contact' => CreateProjectOrderContactByBasketData::fromRequest($request),
            'invoice' => $request->has('invoice') ?
                CreateProjectOrderInvoiceByBasketData::fromRequest($request) :
                CreateProjectOrderInvoiceByBasketData::from([]),

            'company' => $request->has('company') ?
                CreateProjectOrderCompanyByBasketData::fromRequest($request) : null,
        ]);
    }
}
