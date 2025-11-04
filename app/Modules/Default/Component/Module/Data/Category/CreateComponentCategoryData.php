<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Category;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateComponentCategoryData",
 *    required={"category_id"},
 *
 *    @OA\Property(property="category_id", type="string", format="uuid"),
 *    @OA\Property(property="per_page", type="integer", default=20),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class CreateComponentCategoryData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $category_id,
        #[IntegerType]
        public readonly int $per_page = 20,

        #[Nullable, StringType]
        public readonly ?string $template = null,
    ) {}
}
