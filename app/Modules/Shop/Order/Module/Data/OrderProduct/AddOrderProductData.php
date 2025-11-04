<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Product\Module\Entities\Product;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="AddOrderProductData",
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 *    @OA\Property(property="quantity", type="int"),
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="int"),
 *    @OA\Property(property="basePrice", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 * )
 */
final class AddOrderProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public string $productId,
        #[IntegerType]
        public int $quantity,

        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $price,
        #[Required, IntegerType]
        public readonly int $basePrice = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return self::from([
            'productId' => $product->getKey(),
            'quantity' => $product->minimal ?? 1,

            'title' => $product->title,
            'annotation' => $product->annotation,
            'price' => $product->price,
            'currency' => $product->currency,
        ]);
    }
}
