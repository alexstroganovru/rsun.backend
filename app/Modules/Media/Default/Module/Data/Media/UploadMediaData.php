<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Media;

use Media\Default\Module\Dictionaries\MediaDictionary;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotAllowed;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use SplFileInfo;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @OA\Schema(
 *    schema="UploadMediaData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string", nullable=true),
 *    @OA\Property(property="byUrl", type="string", nullable=true),
 *    @OA\Property(property="byFile", type="object", nullable=true),
 *    @OA\Property(property="byFilePath", type="string", nullable=true),
 *    @OA\Property(property="disk", type="string", nullable=true),
 *    @OA\Property(property="properties", ref="#/components/schemas/UploadMediaPropertiesData", nullable=true),
 *    @OA\Property(property="mimeTypes", type="array", @OA\Items(type="string")),
 * )
 */
class UploadMediaData extends UploadMediaWithoutSensitiveData
{
    public array $mimeTypes = MediaDictionary::ALLOWED_MIME_TYPES;

    public function __construct(
        #[Nullable, StringType]
        public readonly string $collection = MediaDictionary::DEFAULT_IMAGE_COLLECTION,

        #[Nullable, StringType]
        ?string $byUrl = null,
        #[Nullable]
        null|SplFileInfo|UploadedFile $byFile = null,
        #[Nullable, StringType]
        ?string $byFilePath = null,

        #[Nullable, StringType]
        public readonly ?string $disk = MediaDictionary::DEFAULT_DISK,

        #[Nullable, ArrayType(UploadMediaPropertiesData::class)]
        ?UploadMediaPropertiesData $properties = null,

        #[Nullable, ArrayType('string')]
        array $mimeTypes = MediaDictionary::UPLOAD_MIME_TYPES,
    ) {
        parent::__construct($byUrl, $byFile, $byFilePath, $properties);

        $this->setMimeTypes($mimeTypes);
    }

    public function setMimeTypes(array $mimeTypes): void
    {
        if (! empty(MediaDictionary::ALLOWED_MIME_TYPES)) {
            $mimeTypes = array_intersect($mimeTypes, MediaDictionary::ALLOWED_MIME_TYPES);

            empty($mimeTypes) && throw new FileMimeTypeNotAllowed();
        }

        $this->mimeTypes = $mimeTypes;
    }
}
