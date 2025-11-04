<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Basket\Product;

use Http\Project\Module\Http\Requests\Web\Basket\Product\DeleteProductBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="DeleteProjectBasketProductData",
 *    required={"productId"},
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 * )
 */
final class DeleteProjectBasketProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $productId,
    ) {}

    public static function fromRequest(DeleteProductBasketWebRequest $request): self
    {
        return self::from([
            'productId' => $request->get('productId'),
        ]);
    }
}
