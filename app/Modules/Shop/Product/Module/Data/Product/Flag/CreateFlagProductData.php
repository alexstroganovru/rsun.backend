<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Flag;

use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateFlagProductData",
 *    required={"title", "bg_color", "color""},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="bg_color", type="string"),
 *    @OA\Property(property="color", type="string"),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
class CreateFlagProductData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Required, StringType]
        public readonly string $bg_color,
        #[Required, StringType]
        public readonly string $color,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
