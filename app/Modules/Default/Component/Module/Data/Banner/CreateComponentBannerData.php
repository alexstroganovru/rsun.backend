<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Banner;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateComponentBannerData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class CreateComponentBannerData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $link = null,

        #[Nullable, StringType]
        public readonly ?string $template = null,
    ) {}
}
