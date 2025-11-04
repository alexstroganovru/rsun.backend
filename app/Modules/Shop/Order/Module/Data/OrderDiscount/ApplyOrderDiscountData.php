<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderDiscount;

use OpenApi\Annotations as OA;
use Shop\Discount\Module\Entities\Discount;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="ApplyOrderDiscountData",
 *     required={"discountId"},
 *
 *    @OA\Property(property="discountId", type="string", format="uuid"),
 * )
 */
class ApplyOrderDiscountData extends AbstractData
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
