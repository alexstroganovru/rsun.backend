<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Basket\Product;

use Http\Project\Module\Http\Requests\Web\Basket\Product\AddProductBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;

/**
 * @OA\Schema(
 *    schema="AddProjectBasketProductData",
 *    required={"productId"},
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 *    @OA\Property(property="quantity", type="int", nullable=true),
 * )
 */
final class AddProjectBasketProductData extends AbstractData
{
    public function __construct(
        public readonly string $productId,
        public readonly ?int $quantity = null,
    ) {}

    public static function fromRequest(AddProductBasketWebRequest $request): self
    {
        return self::from([
            'productId' => $request->get('productId'),
            'quantity' => $request->get('quantity'),
        ]);
    }
}
