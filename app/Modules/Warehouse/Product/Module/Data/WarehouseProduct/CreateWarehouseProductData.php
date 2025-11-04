<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Data\WarehouseProduct;

use App\Enums\CurrencyEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;
use Warehouse\Product\Module\Data\AbstractData;

/**
 * @OA\Schema(
 *    schema="CreateWarehouseProductData",
 *    required={"identifier"},
 *
 *    @OA\Property(property="identifier", type="string"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="price", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="quantity", type="int", default=0),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 * )
 */
class CreateWarehouseProductData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $identifier,

        #[Nullable, StringType]
        public readonly ?string $title = null,

        #[Required, IntegerType]
        public readonly int $price = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,

        #[Required, IntegerType]
        public readonly int $quantity = 0,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,
    ) {}
}
