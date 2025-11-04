<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketDiscount;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Shop\Discount\Module\Entities\Discount;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="ApplyBasketDiscountData",
 *    required={"discountId"},
 *
 *    @OA\Property(property="discountId", type="string", format="uuid"),
 * )
 */
class ApplyBasketDiscountData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $discountId,
    ) {}

    public static function fromEntity(Discount $discount): self
    {
        return self::from([
            'discountId' => $discount->getKey(),
        ]);
    }
}
