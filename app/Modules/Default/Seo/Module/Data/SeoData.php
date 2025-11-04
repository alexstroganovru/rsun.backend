<?php

declare(strict_types=1);

namespace Default\Seo\Module\Data;

use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="SeoData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="keywords", type="string", nullable=true),
 * )
 */
final class SeoData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $description = null,
        #[Nullable, StringType]
        public readonly ?string $keywords = null,
    ) {}
}
