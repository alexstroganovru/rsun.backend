<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\Page;

use Default\Page\Module\Data\AbstractData;
use Default\Seo\Module\Data\SeoData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreatePageData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="seo", ref="#/components/schemas/SeoData", nullable=true),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
class CreatePageData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[Nullable, ArrayType(SeoData::class)]
        public readonly ?SeoData $seo = null,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
