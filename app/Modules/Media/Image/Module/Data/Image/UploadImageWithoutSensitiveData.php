<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Image;

use Media\Default\Module\Data\Media\UploadMediaWithoutSensitiveData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use SplFileInfo;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @OA\Schema(
 *    schema="UploadImageWithoutSensitiveData",
 *
 *    @OA\Property(property="byUrl", type="string", nullable=true),
 *    @OA\Property(property="byFile", type="object", nullable=true),
 *    @OA\Property(property="byFilePath", type="string", nullable=true),
 *    @OA\Property(property="properties", ref="#/components/schemas/UploadImagePropertiesData", nullable=true),
 * )
 */
class UploadImageWithoutSensitiveData extends UploadMediaWithoutSensitiveData
{
    public function __construct(
        #[Nullable, StringType]
        ?string $byUrl = null,
        #[Nullable]
        null|SplFileInfo|UploadedFile $byFile = null,
        #[Nullable, StringType]
        ?string $byFilePath = null,
        #[Nullable, ArrayType(UploadImagePropertiesData::class)]
        ?UploadImagePropertiesData $properties = null,
    ) {
        parent::__construct($byUrl, $byFile, $byFilePath, $properties);
    }
}
