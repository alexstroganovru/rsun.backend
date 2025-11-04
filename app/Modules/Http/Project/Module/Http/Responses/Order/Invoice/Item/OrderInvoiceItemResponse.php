<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice\Item;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="OrderInvoiceItemResponse",
 *
 *    @OA\Property(property="type", type="string", default="invoice_item"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/OrderInvoiceItemAttributesResponse"),
 * )
 */
class OrderInvoiceItemResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(OrderInvoiceItemAttributesResponse::class)]
        public readonly OrderInvoiceItemAttributesResponse $attributes,
    ) {}

    public static function fromEntity(InvoiceItem $invoiceItem): self
    {
        return self::from([
            'id' => $invoiceItem->getKey(),
            'type' => $invoiceItem->getMorphClass(),
            'attributes' => OrderInvoiceItemAttributesResponse::fromEntity($invoiceItem),
        ]);
    }
}
