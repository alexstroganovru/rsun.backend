<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket;

use App\Enums\CurrencyEnum;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Basket\Module\Entities\Basket;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="BasketAmountsResponse",
 *
 *    @OA\Property(property="total", type="double", default=0),
 *    @OA\Property(property="products", type="double", default=0),
 *    @OA\Property(property="discounts", type="double", default=0),
 *    @OA\Property(property="coupons", type="double", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 * )
 */
class BasketAmountsResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Numeric]
        public readonly float $total = 0,
        #[Required, Numeric]
        public readonly float $products = 0,
        #[Required, Numeric]
        public readonly float $discounts = 0,
        #[Required, Numeric]
        public readonly float $coupons = 0,
        #[Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,
    ) {}

    public static function fromEntity(Basket $basket): self
    {
        $amounts = $basket->amounts;

        return self::from([
            'total' => floatAmount($amounts->total),
            'products' => floatAmount($amounts->products),
            'discounts' => floatAmount($amounts->discounts),
            'coupons' => floatAmount($amounts->coupons),
            'currency' => $amounts->currency,
        ]);
    }
}
