<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\Invoice;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="OrderInvoiceResponse",
 *
 *    @OA\Property(property="type", type="string", default="invoice"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/OrderInvoiceAttributesResponse"),
 *    @OA\Property(property="relationships", ref="#/components/schemas/OrderInvoiceRelationshipsResponse"),
 * )
 */
class OrderInvoiceResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(OrderInvoiceAttributesResponse::class)]
        public readonly OrderInvoiceAttributesResponse $attributes,
        #[Required, ArrayType(OrderInvoiceRelationshipsResponse::class)]
        public readonly OrderInvoiceRelationshipsResponse $relationships,
    ) {}

    public static function fromEntity(Invoice $invoice): self
    {
        return self::from([
            'id' => $invoice->getKey(),
            'type' => $invoice->getMorphClass(),
            'attributes' => OrderInvoiceAttributesResponse::fromEntity($invoice),
            'relationships' => OrderInvoiceRelationshipsResponse::fromEntity($invoice),
        ]);
    }
}
