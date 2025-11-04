<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product;

use App\Enums\CurrencyEnum;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketProduct;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="BasketProductAttributesResponse",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="quantity", type="int", default=0),
 *    @OA\Property(property="price", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="amount", type="int", default=0),
 *    @OA\Property(property="isBlank", type="boolean", default=false),
 * )
 */
class BasketProductAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,
        #[Required, IntegerType]
        public readonly int $quantity = 0,
        #[Required, Numeric]
        public readonly float $price = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,
        #[Required, Numeric]
        public readonly float $amount = 0,
        #[BooleanType]
        public readonly bool $isBlank = false,
    ) {}

    public static function fromEntity(BasketProduct $basketProduct): self
    {
        return self::from([
            'title' => $basketProduct->title,
            'annotation' => $basketProduct->annotation,

            'price' => $basketProduct->price_float,
            'currency' => $basketProduct->currency,
            'quantity' => $basketProduct->quantity,

            'amount' => $basketProduct->amount_float,

            'isBlank' => ! $basketProduct->has_product,
        ]);
    }
}
