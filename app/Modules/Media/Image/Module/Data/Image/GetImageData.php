<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Image;

use Media\Image\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetImageData",
 *
 *    @OA\Property(property="imageId", type="string", nullable=true),
 *    @OA\Property(property="collection", type="string", nullable=true),
 * )
 */
class GetImageData extends AbstractData
{
    public function __construct(
        #[Nullable, Uuid]
        public readonly ?string $imageId = null,

        #[Nullable, StringType]
        public readonly ?string $collection = null,
    ) {}
}
