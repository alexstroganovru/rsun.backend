<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice\Item;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Support\Collection;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="OrderInvoiceItemListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/OrderInvoiceItemResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<OrderInvoiceItemResponse> $data
 */
class OrderInvoiceItemListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(OrderInvoiceItemResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $invoiceItemList): self
    {
        return self::from([
            'data' => OrderInvoiceItemResponse::collect(
                $invoiceItemList
                    ->map(static fn (InvoiceItem $invoiceItem) => OrderInvoiceItemResponse::fromEntity($invoiceItem)),
                DataCollection::class
            ),
            'count' => $invoiceItemList->count(),
        ]);
    }
}
