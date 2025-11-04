<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;

/**
 * @OA\Schema(
 *    schema="OrderAmountsData",
 *
 *    @OA\Property(property="total", type="int", default=0),
 *    @OA\Property(property="products", type="int", default=0,
 *    @OA\Property(property="discounts", type="int", default=0),
 *    @OA\Property(property="coupons", type="int", default=0),
 *    @OA\Property(property="invoices", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 * )
 */
final class OrderAmountsData extends AbstractData
{
    public int $total = 0;

    public function __construct(
        #[IntegerType]
        public readonly int $products = 0,
        #[IntegerType]
        public readonly int $discounts = 0,
        #[IntegerType]
        public readonly int $coupons = 0,
        #[IntegerType]
        public readonly int $invoices = 0,
        #[Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,
    ) {
        $this->calculateTotal();
    }

    public static function from(mixed ...$payloads): static
    {
        $self = parent::from(...$payloads);
        $self->calculateTotal();

        return $self;
    }

    private function calculateTotal(): void
    {
        $this->total = $this->products - $this->discounts - $this->coupons;
    }
}
