<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Gallery;

use Media\Default\Module\Dictionaries\MediaDictionary;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotAllowed;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @OA\Schema(
 *    schema="UploadMediaGalleryData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string", nullable=true),
 *    @OA\Property(property="byUrls", type="array", @OA\Items(type="string"), nullable=true),
 *    @OA\Property(property="byFiles", type="array", @OA\Items(type="object"), nullable=true),
 *    @OA\Property(property="byFolder", type="string", nullable=true),
 *    @OA\Property(property="disk", type="string", nullable=true),
 *    @OA\Property(property="mimes", type="array", @OA\Items(type="string")),
 * )
 */
class UploadMediaGalleryData extends UploadMediaGalleryWithoutSensitiveData
{
    public array $mimeTypes = MediaDictionary::ALLOWED_MIME_TYPES;

    public function __construct(
        #[Required, StringType]
        public readonly string $collection = MediaDictionary::DEFAULT_IMAGE_GALLERY_COLLECTION,

        #[Nullable, ArrayType('string')]
        ?array $byUrls = null,
        #[Nullable, ArrayType(UploadedFile::class)]
        ?array $byFiles = null,
        #[Nullable, StringType]
        ?string $byFolder = null,

        #[Nullable, StringType]
        public readonly ?string $disk = MediaDictionary::DEFAULT_DISK,

        #[Nullable, ArrayType('string')]
        array $mimeTypes = MediaDictionary::UPLOAD_MIME_TYPES,
    ) {
        parent::__construct($byUrls, $byFiles, $byFolder);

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
