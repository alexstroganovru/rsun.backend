<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Discount;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderDiscount;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="OrderDiscountResponse",
 *
 *    @OA\Property(property="type", type="string", default="order_discount"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/OrderDiscountAttributesResponse"),
 * )
 */
class OrderDiscountResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(OrderDiscountAttributesResponse::class)]
        public readonly OrderDiscountAttributesResponse $attributes,
    ) {}

    public static function fromEntity(OrderDiscount $orderDiscount): self
    {
        return self::from([
            'id' => $orderDiscount->getDiscountId(),
            'type' => $orderDiscount->getMorphClass(),
            'attributes' => OrderDiscountAttributesResponse::fromEntity($orderDiscount),
        ]);
    }
}
