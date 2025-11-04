<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Media;

use Media\Default\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetMediaData",
 *
 *    @OA\Property(property="mediaId", type="string", nullable=true),
 *    @OA\Property(property="collection", type="string", nullable=true),
 * )
 */
class GetMediaData extends AbstractData
{
    public function __construct(
        #[Nullable, Uuid]
        public readonly ?string $mediaId = null,

        #[Nullable, StringType]
        public readonly ?string $collection = null,
    ) {}
}
