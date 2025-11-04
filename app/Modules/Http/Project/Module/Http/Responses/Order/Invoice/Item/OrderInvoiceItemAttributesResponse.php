<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice\Item;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderInvoiceItemAttributesResponse",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="double", default=0),
 *    @OA\Property(property="discount", type="double", default=0),
 *    @OA\Property(property="quantity", type="int", default=0),
 *    @OA\Property(property="amount", type="double", default=0),
 * )
 */
class OrderInvoiceItemAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,
        #[Required, Numeric]
        public readonly float $price = 0,
        #[Required, Numeric]
        public readonly float $discount = 0,
        #[Required, Numeric]
        public readonly int $quantity = 0,
        #[Required, Numeric]
        public readonly float $amount = 0,
    ) {}

    public static function fromEntity(InvoiceItem $invoiceItem): self
    {
        return self::from([
            'title' => $invoiceItem->title,
            'annotation' => $invoiceItem->annotation,

            'price' => $invoiceItem->price_float,
            'discount' => $invoiceItem->discount_float,
            'quantity' => $invoiceItem->quantity,

            'amount' => $invoiceItem->amount_float,
        ]);
    }
}
