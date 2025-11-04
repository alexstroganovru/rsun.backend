<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Discount;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketDiscount;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="BasketDiscountAttributesResponse",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
class BasketDiscountAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue,
    ) {}

    public static function fromEntity(BasketDiscount $basketDiscount): self
    {
        return self::from([
            'title' => $basketDiscount->title,
            'appliedValue' => $basketDiscount->applied_value,
        ]);
    }
}
