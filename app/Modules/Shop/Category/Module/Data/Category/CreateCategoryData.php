<?php

declare(strict_types=1);

namespace Shop\Category\Module\Data\Category;

use OpenApi\Annotations as OA;
use Shop\Category\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateCategoryData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class CreateCategoryData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,
        #[Nullable, StringType]
        public readonly ?string $description = null,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
