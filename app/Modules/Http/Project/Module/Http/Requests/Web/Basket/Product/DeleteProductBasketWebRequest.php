<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Requests\Web\Basket\Product;

use Http\Project\Module\Http\Requests\Web\AbstractWebRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="DeleteProductBasketWebRequest",
 *    required={"productId"},
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 * )
 */
final class DeleteProductBasketWebRequest extends AbstractWebRequest
{
    public function rules(): array
    {
        return [
            'productId' => ['required', 'uuid'],
        ];
    }
}
