<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketProduct;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Shop\Basket\Module\Entities\BasketProduct;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="DeleteBasketBlankProductData",
 *    required={"id"},
 *
 *    @OA\Property(property="id", type="string", format="uuid"),
 * )
 */
final class DeleteBasketBlankProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
    ) {}

    public static function fromEntity(BasketProduct $basketProduct): self
    {
        return self::from([
            'id' => $basketProduct->getKey(),
        ]);
    }
}
