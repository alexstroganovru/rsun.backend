<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Image;

use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;
use Media\Image\Module\Exceptions\ImageMimeTypeNotAllowed;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use SplFileInfo;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @OA\Schema(
 *    schema="UploadImageData",
 *
 *    @OA\Property(property="collection", type="string", nullable=true, default="image-default"),
 *    @OA\Property(property="byUrl", type="string", nullable=true),
 *    @OA\Property(property="byFile", type="object", nullable=true),
 *    @OA\Property(property="byFilePath", type="string", nullable=true),
 *    @OA\Property(property="disk", type="string", nullable=true),
 *    @OA\Property(property="properties", ref="#/components/schemas/UploadImagePropertiesData", nullable=true),
 *    @OA\Property(property="mimeTypes", type="array", @OA\Items(type="string")),
 * )
 */
final class UploadImageData extends UploadMediaData
{
    public array $mimeTypes = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public function __construct(
        #[Nullable, StringType]
        string $collection = ImageMediaDictionary::DEFAULT_IMAGE_COLLECTION,

        #[Nullable, StringType]
        ?string $byUrl = null,
        #[Nullable]
        null|SplFileInfo|UploadedFile $byFile = null,
        #[Nullable, StringType]
        ?string $byFilePath = null,

        #[Nullable, StringType]
        ?string $disk = ImageMediaDictionary::DEFAULT_DISK,

        #[Nullable, ArrayType(UploadImagePropertiesData::class)]
        ?UploadImagePropertiesData $properties = null,

        #[Nullable, ArrayType('string')]
        array $mimeTypes = ImageMediaDictionary::UPLOAD_MIME_TYPES,
    ) {
        parent::__construct($collection, $byUrl, $byFile, $byFilePath, $properties, $disk, $mimeTypes);
    }

    public function setMimeTypes(array $mimeTypes): void
    {
        if (! empty(ImageMediaDictionary::ALLOWED_MIME_TYPES)) {
            $mimeTypes = array_intersect($mimeTypes, ImageMediaDictionary::ALLOWED_MIME_TYPES);

            empty($mimeTypes) && throw new ImageMimeTypeNotAllowed();
        }

        $this->mimeTypes = $mimeTypes;
    }
}
