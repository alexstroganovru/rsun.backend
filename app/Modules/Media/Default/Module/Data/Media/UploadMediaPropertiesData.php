<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Media;

use Media\Default\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="UploadMediaPropertiesData",
 *
 *    @OA\Property(property="name", type="string", nullable=true),
 *    @OA\Property(property="fileName", type="string", nullable=true),
 * )
 */
class UploadMediaPropertiesData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $name = null,
        #[Nullable, StringType]
        public readonly ?string $fileName = null,
    ) {}
}
