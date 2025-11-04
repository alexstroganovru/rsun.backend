<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateOrderProductData",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="int"),
 *    @OA\Property(property="basePrice", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="quantity", type="int", default=0),
 * )
 */
class CreateOrderProductData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public string $title,
        #[Required, IntegerType]
        public int $price,
        #[Required, IntegerType]
        public int $basePrice = 0,
        #[Required, IntegerType]
        public int $quantity = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public CurrencyEnum $currency = CurrencyEnum::RUB,
        #[Nullable, StringType]
        public ?string $annotation = null,
    ) {}
}
