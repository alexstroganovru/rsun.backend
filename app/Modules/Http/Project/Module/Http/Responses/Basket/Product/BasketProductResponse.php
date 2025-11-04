<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketProduct;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="BasketProductResponse",
 *
 *    @OA\Property(property="type", type="string", default="basket_product"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/BasketProductAttributesResponse"),
 * )
 */
class BasketProductResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(BasketProductAttributesResponse::class)]
        public readonly BasketProductAttributesResponse $attributes,
    ) {}

    public static function fromEntity(BasketProduct $basketProduct): self
    {
        return self::from([
            'id' => ($basketProduct->getProductId() ?? $basketProduct->getKey()),
            'type' => $basketProduct->getMorphClass(),
            'attributes' => BasketProductAttributesResponse::fromEntity($basketProduct),
        ]);
    }
}
