<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Product\Module\Entities\Product;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="DeleteOrderProductListData",
 *    required={"productIdList"},
 *
 *    @OA\Property(property="productIdList", type="array", @OA\Items(type="string", format="uuid")),
 * )
 */
final class DeleteOrderProductListData extends AbstractData
{
    public function __construct(
        #[Required, ArrayType('string')]
        public readonly array $productIdList,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return self::from([
            'productIdList' => [$product->getKey()],
        ]);
    }
}
