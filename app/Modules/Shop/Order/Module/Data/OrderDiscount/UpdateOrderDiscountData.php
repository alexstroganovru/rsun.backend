<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderDiscount;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="UpdateOrderDiscountData",
 *    required={"title", "appliedValue"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="appliedValue", type="int"),
 * )
 */
final class UpdateOrderDiscountData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, IntegerType]
        public readonly int $appliedValue,
    ) {}
}
