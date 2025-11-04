<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\InvoiceItem;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Symfony\Contracts\Service\Attribute\Required;

/**
 * @OA\Schema(
 *    schema="CreateInvoiceItemData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="integer", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="discount", type="integer", default=0),
 *    @OA\Property(property="quantity", type="integer", default=1),
 *    @OA\Property(property="productId", type="string", format="uuid", nullable=true),
 * )
 */
final class CreateInvoiceItemData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[Nullable, IntegerType]
        public readonly int $price = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,

        #[Nullable, IntegerType]
        public readonly int $discount = 0,
        #[Nullable, IntegerType]
        public readonly int $quantity = 1,

        #[Nullable, Uuid]
        public readonly ?string $productId = null,
    ) {}

    public static function fromEntity(InvoiceItem $invoiceItem): self
    {
        return self::from([
            'title' => $invoiceItem->title,
            'annotation' => $invoiceItem->annotation,

            'price' => $invoiceItem->price,
            'currency' => $invoiceItem->currency,

            'discount' => $invoiceItem->discount,
            'quantity' => $invoiceItem->quantity,

            'productId' => $invoiceItem->getProductId(),
        ]);
    }
}
