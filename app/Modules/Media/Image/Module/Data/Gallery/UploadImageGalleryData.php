<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Gallery;

use Media\Default\Module\Data\Gallery\UploadMediaGalleryData;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;
use Media\Image\Module\Exceptions\ImageMimeTypeNotAllowed;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @OA\Schema(
 *    schema="UploadImageGalleryData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string", default="image_gallery-default"),
 *    @OA\Property(property="byUrls", type="array", @OA\Items(type="string"), nullable=true),
 *    @OA\Property(property="byFiles", type="array", @OA\Items(type="object"), nullable=true),
 *    @OA\Property(property="byFolder", type="string", nullable=true),
 *    @OA\Property(property="disk", type="string", nullable=true),
 *    @OA\Property(property="mimes", type="array", @OA\Items(type="string")),
 * )
 */
final class UploadImageGalleryData extends UploadMediaGalleryData
{
    public array $mimeTypes = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public function __construct(
        #[Required, StringType]
        string $collection = ImageMediaDictionary::DEFAULT_IMAGE_GALLERY_COLLECTION,

        #[Nullable, ArrayType('string')]
        ?array $byUrls = null,
        #[Nullable, ArrayType(UploadedFile::class)]
        ?array $byFiles = null,
        #[Nullable, StringType]
        ?string $byFolder = null,

        #[Nullable, StringType]
        ?string $disk = ImageMediaDictionary::DEFAULT_DISK,

        #[Nullable, ArrayType('string')]
        array $mimeTypes = ImageMediaDictionary::UPLOAD_MIME_TYPES,
    ) {
        parent::__construct($collection, $byUrls, $byFiles, $byFolder, $disk, $mimeTypes);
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
