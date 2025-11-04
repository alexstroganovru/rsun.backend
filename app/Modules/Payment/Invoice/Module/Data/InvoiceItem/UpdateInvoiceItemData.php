<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\InvoiceItem;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Symfony\Contracts\Service\Attribute\Required;

/**
 * @OA\Schema(
 *    schema="UpdateInvoiceItemData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="integer", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="discount", type="integer", default=0),
 *    @OA\Property(property="quantity", type="integer", default=1),
 * )
 */
final class UpdateInvoiceItemData extends AbstractData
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
    ) {}
}
