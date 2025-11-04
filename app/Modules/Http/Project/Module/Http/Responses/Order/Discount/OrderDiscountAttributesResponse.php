<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Discount;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Entities\OrderDiscount;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderDiscountAttributesResponse",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
class OrderDiscountAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue,
    ) {}

    public static function fromEntity(OrderDiscount $orderDiscount): self
    {
        return self::from([
            'title' => $orderDiscount->title,
            'appliedValue' => $orderDiscount->applied_value,
        ]);
    }
}
