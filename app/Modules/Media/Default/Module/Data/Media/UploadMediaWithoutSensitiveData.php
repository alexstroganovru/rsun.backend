<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Media;

use Media\Default\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use SplFileInfo;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @OA\Schema(
 *    schema="UploadMediaWithoutSensitiveData",
 *
 *    @OA\Property(property="byUrl", type="string", nullable=true),
 *    @OA\Property(property="byFile", type="object", nullable=true),
 *    @OA\Property(property="byFilePath", type="string", nullable=true),
 *    @OA\Property(property="properties", ref="#/components/schemas/UploadMediaPropertiesData", nullable=true),
 * )
 */
class UploadMediaWithoutSensitiveData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $byUrl = null,
        #[Nullable]
        public readonly null|SplFileInfo|UploadedFile $byFile = null,
        #[Nullable, StringType]
        public readonly ?string $byFilePath = null,
        #[Nullable, ArrayType(UploadMediaPropertiesData::class)]
        public readonly ?UploadMediaPropertiesData $properties = null,
    ) {}
}
