<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderProduct;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="OrderProductResponse",
 *
 *    @OA\Property(property="type", type="string", default="order_product"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/OrderProductAttributesResponse"),
 * )
 */
class OrderProductResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(OrderProductAttributesResponse::class)]
        public readonly OrderProductAttributesResponse $attributes,
    ) {}

    public static function fromEntity(OrderProduct $orderProduct): self
    {
        return self::from([
            'id' => ($orderProduct->getProductId() ?? $orderProduct->getKey()),
            'type' => $orderProduct->getMorphClass(),
            'attributes' => OrderProductAttributesResponse::fromEntity($orderProduct),
        ]);
    }
}
