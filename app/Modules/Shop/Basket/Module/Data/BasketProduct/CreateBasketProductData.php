<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketProduct;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateBasketProductData",
 *    required={"title", "price"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="int"),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="quantity", type="int", default=0),
 * )
 */
class CreateBasketProductData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $price,
        #[Required, IntegerType]
        public readonly int $quantity = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,
    ) {}
}
