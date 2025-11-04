<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Discount;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Illuminate\Database\Eloquent\Collection;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\BasketDiscount;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="BasketCouponListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/BasketDiscountResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<BasketDiscountResponse> $data
 */
class BasketDiscountListResponse extends AbstractResponse
{
    public function __construct(
        #[Required, DataCollectionOf(BasketDiscountResponse::class)]
        public readonly DataCollection $data,
        #[Required, IntegerType]
        public readonly int $count = 0,
    ) {}

    public static function fromCollection(Collection $discountList): self
    {
        return self::from([
            'data' => BasketDiscountResponse::collect(
                $discountList
                    ->map(static fn (BasketDiscount $basketDiscount) => BasketDiscountResponse::fromEntity($basketDiscount)),
                DataCollection::class
            ),
            'count' => $discountList->count(),
        ]);
    }
}
