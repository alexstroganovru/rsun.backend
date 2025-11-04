<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Basket\Product;

use Http\Project\Module\Http\Requests\Web\Basket\Product\DeleteProductListBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="DeleteProjectBasketProductListData",
 *    required={"productId"},
 *
 *    @OA\Property(property="productIdList", type="array", @OA\Items(type="string", format="uuid")),
 * )
 */
final class DeleteProjectBasketProductListData extends AbstractData
{
    public function __construct(
        #[Required, ArrayType('string')]
        public readonly array $productIdList,
    ) {}

    public static function fromRequest(DeleteProductListBasketWebRequest $request): self
    {
        return self::from([
            'productIdList' => $request->get('productIdList'),
        ]);
    }
}
