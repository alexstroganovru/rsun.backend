<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Discount;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketDiscount;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="BasketDiscountResponse",
 *
 *    @OA\Property(property="type", type="string", default="basket_discount"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/BasketDiscountAttributesResponse"),
 * )
 */
class BasketDiscountResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(BasketDiscountAttributesResponse::class)]
        public readonly BasketDiscountAttributesResponse $attributes,
    ) {}

    public static function fromEntity(BasketDiscount $basketDiscount): self
    {
        return self::from([
            'id' => $basketDiscount->getDiscountId(),
            'type' => $basketDiscount->getMorphClass(),
            'attributes' => BasketDiscountAttributesResponse::fromEntity($basketDiscount),
        ]);
    }
}
