<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Support\Collection;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\Invoice;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="OrderProductListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/OrderInvoiceResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 *     @OA\Property(property="quantity", type="int", default=0),
 * )
 *
 * @property-read DataCollection<OrderInvoiceResponse> $data
 */
class OrderInvoiceListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(OrderInvoiceResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $invoiceList): self
    {
        return self::from([
            'data' => OrderInvoiceResponse::collect(
                $invoiceList
                    ->map(static fn (Invoice $invoice) => OrderInvoiceResponse::fromEntity($invoice)),
                DataCollection::class
            ),
            'count' => $invoiceList->count(),
        ]);
    }
}
