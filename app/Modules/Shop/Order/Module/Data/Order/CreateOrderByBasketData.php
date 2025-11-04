<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Data\Order\Invoice\CreateOrderInvoiceData;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;

/**
 * @OA\Schema(
 *    schema="CreateOrderByBasketData",
 *
 *    @OA\Property(property="contact", ref="#/components/schemas/CreateOrderContactData", nullable=true),
 *    @OA\Property(property="invoice", ref="#/components/schemas/CreateOrderInvoiceData", nullable=true),
 * )
 */
final class CreateOrderByBasketData extends AbstractData
{
    public function __construct(
        #[Nullable, ArrayType(CreateOrderContactData::class)]
        public readonly ?CreateOrderContactData $contact = null,

        #[Nullable, ArrayType(CreateOrderInvoiceData::class)]
        public readonly ?CreateOrderInvoiceData $invoice = null,
    ) {}
}
