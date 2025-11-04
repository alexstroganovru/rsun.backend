<?php

declare(strict_types=1);

namespace Project\Product\Module\Data\ProjectProduct;

use App\Enums\CurrencyEnum;
use Default\Seo\Module\Data\SeoData;
use OpenApi\Annotations as OA;
use Project\Product\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateProjectProductData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="specification", type="string", nullable=true),
 *    @OA\Property(property="variant", type="string", nullable=true),
 *    @OA\Property(property="article", type="string", nullable=true),
 *    @OA\Property(property="minimal", type="int", default=1),
 *    @OA\Property(property="unit", type="string", nullable=true),
 *    @OA\Property(property="price", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="seo", ref="#/components/schemas/SeoData", nullable=true),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="page_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class CreateProjectProductData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $variant = null,

        #[Nullable, StringType]
        public readonly ?string $annotation = null,
        #[Nullable, StringType]
        public readonly ?string $description = null,
        #[Nullable, StringType]
        public readonly ?string $specification = null,

        #[Nullable, StringType]
        public readonly ?string $article = null,

        #[Required, IntegerType]
        public readonly int $minimal = 1,

        #[Nullable, StringType]
        public readonly ?string $unit = null,

        #[Required, IntegerType]
        public readonly int $price = 0,
        #[Nullable, Enum(CurrencyEnum::class)]
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,

        #[Nullable, ArrayType(SeoData::class)]
        public readonly ?SeoData $seo = null,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,
        #[Nullable, Uuid]
        public readonly ?string $page_id = null,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
