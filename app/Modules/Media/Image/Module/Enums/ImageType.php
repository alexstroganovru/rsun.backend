<?php

declare(strict_types=1);

namespace Media\Image\Module\Enums;

use App\Enums\Contracts\EnumContract;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;
use Media\Image\Module\Exceptions\ImageMimeTypeNotFound;
use Media\Image\Module\Exceptions\ImageMimeTypeSlugNotFound;

enum ImageType: string implements EnumContract
{
    case JPG = ImageMediaDictionary::FILE_JPG_EXTENSION;
    case JPEG = ImageMediaDictionary::FILE_JPEG_EXTENSION;

    case WEBP = ImageMediaDictionary::FILE_WEBP_EXTENSION;

    case PNG = ImageMediaDictionary::FILE_PNG_EXTENSION;

    case GIF = ImageMediaDictionary::FILE_GIF_EXTENSION;

    case BMP = ImageMediaDictionary::FILE_BMP_EXTENSION;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            ImageMediaDictionary::FILE_JPG_EXTENSION => self::JPG,
            ImageMediaDictionary::FILE_JPEG_EXTENSION => self::JPEG,
            ImageMediaDictionary::FILE_WEBP_EXTENSION => self::WEBP,
            ImageMediaDictionary::FILE_PNG_EXTENSION => self::PNG,
            ImageMediaDictionary::FILE_GIF_EXTENSION => self::GIF,
            ImageMediaDictionary::FILE_BMP_EXTENSION => self::BMP,
            default => throw ImageMimeTypeSlugNotFound::create($slug)
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::JPG => ImageMediaDictionary::FILE_JPG_EXTENSION,
            self::JPEG => ImageMediaDictionary::FILE_JPEG_EXTENSION,
            self::WEBP => ImageMediaDictionary::FILE_WEBP_EXTENSION,
            self::PNG => ImageMediaDictionary::FILE_PNG_EXTENSION,
            self::GIF => ImageMediaDictionary::FILE_GIF_EXTENSION,
            self::BMP => ImageMediaDictionary::FILE_BMP_EXTENSION,
            default => throw ImageMimeTypeNotFound::create($this->value),
        };
    }

    public function getMimeType(): string
    {
        return match ($this) {
            self::JPG => ImageMediaDictionary::FILE_JPG_MIME_TYPE,
            self::JPEG => ImageMediaDictionary::FILE_JPEG_MIME_TYPE,
            self::WEBP => ImageMediaDictionary::FILE_WEBP_MIME_TYPE,
            self::PNG => ImageMediaDictionary::FILE_PNG_MIME_TYPE,
            self::GIF => ImageMediaDictionary::FILE_GIF_MIME_TYPE,
            self::BMP => ImageMediaDictionary::FILE_BMP_MIME_TYPE,
            default => throw ImageMimeTypeNotFound::create($this->value),
        };
    }
}
