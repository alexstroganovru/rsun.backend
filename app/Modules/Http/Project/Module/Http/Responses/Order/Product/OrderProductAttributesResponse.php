<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Product;

use App\Enums\CurrencyEnum;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderProduct;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderProductAttributesResponse",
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
class OrderProductAttributesResponse extends AbstractResponse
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

    public static function fromEntity(OrderProduct $orderProduct): self
    {
        return self::from([
            'title' => $orderProduct->title,
            'annotation' => $orderProduct->annotation,

            'price' => $orderProduct->price_float,
            'currency' => $orderProduct->currency,
            'quantity' => $orderProduct->quantity,

            'amount' => $orderProduct->amount_float,

            'isBlank' => ! $orderProduct->has_product,
        ]);
    }
}
