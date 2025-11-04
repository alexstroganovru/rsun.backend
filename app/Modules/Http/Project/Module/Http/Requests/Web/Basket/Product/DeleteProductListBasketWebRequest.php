<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Requests\Web\Basket\Product;

use Http\Project\Module\Http\Requests\Web\AbstractWebRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="DeleteProductListBasketWebRequest",
 *    required={"productIdList"},
 *
 *    @OA\Property(property="productIdList", type="array", @OA\Items(type="string", format="uuid")),
 * )
 */
final class DeleteProductListBasketWebRequest extends AbstractWebRequest
{
    public function rules(): array
    {
        return [
            'productIdList' => ['required', 'array'],
            'productIdList.*' => ['required', 'uuid'],
        ];
    }
}
