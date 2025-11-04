<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketDiscount;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateBasketDiscountData",
 *    required={"discountId", "title", "appliedValue"},
 *
 *    @OA\Property(property="discountId", type="string", format="uuid"),
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
final class CreateBasketDiscountData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $discountId,
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue,
    ) {}

    public static function fromEntity(Discount $discount): self
    {
        return self::from([
            'discountId' => $discount->getKey(),

            'title' => $discount->title,
            'appliedValue' => $discount->type === DiscountTypeEnum::FIXED_AMOUNT ? $discount->value : 0,
        ]);
    }
}
