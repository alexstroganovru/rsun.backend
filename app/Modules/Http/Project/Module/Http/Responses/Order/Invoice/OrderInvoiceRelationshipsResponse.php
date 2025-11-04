<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\Order\Invoice\Item\OrderInvoiceItemListResponse;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\Invoice;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderInvoiceRelationshipsResponse",
 *
 *    @OA\Property(property="itemList", ref="#/components/schemas/OrderInvoiceItemListResponse", nullable=true),
 * )
 */
class OrderInvoiceRelationshipsResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly ?OrderInvoiceItemListResponse $itemList = null,
    ) {}

    public static function fromEntity(Invoice $invoice): self
    {
        return self::from([
            'itemList' => OrderInvoiceItemListResponse::fromCollection($invoice->itemList),
        ]);
    }
}
