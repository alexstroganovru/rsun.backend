<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketProduct;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateBasketProductData",
 *    required={"title", "price"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="price", type="int"),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="quantity", type="int", default=0),
 * )
 */
final class UpdateBasketProductData extends CreateBasketProductData {}
