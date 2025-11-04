<?php

declare(strict_types=1);

namespace Media\Image\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;

class ImageMediaDictionary extends AbstractDictionary
{
    public const string MORPH_ALIAS = 'media_image';

    // COLLECTION

    public const ?string DEFAULT_DISK = null;

    public const string DEFAULT_IMAGE_COLLECTION = 'image-default';

    public const string DEFAULT_IMAGE_GALLERY_COLLECTION = 'image_gallery-default';

    // FILE

    public const string FILE_JPEG_EXTENSION = 'jpeg';

    public const string FILE_JPEG_MIME_TYPE = 'image/jpeg';

    public const string FILE_JPG_EXTENSION = 'jpg';

    public const string FILE_JPG_MIME_TYPE = 'image/jpg';

    public const string FILE_WEBP_EXTENSION = 'webp';

    public const string FILE_WEBP_MIME_TYPE = 'image/webp';

    public const string FILE_PNG_EXTENSION = 'png';

    public const string FILE_PNG_MIME_TYPE = 'image/png';

    public const string FILE_GIF_EXTENSION = 'gif';

    public const string FILE_GIF_MIME_TYPE = 'image/gif';

    public const string FILE_BMP_EXTENSION = 'bmp';

    public const string FILE_BMP_MIME_TYPE = 'image/bmp';

    // MIME TYPE

    public const array ALLOWED_MIME_TYPES = [
        self::FILE_JPG_MIME_TYPE,
        self::FILE_JPEG_MIME_TYPE,
        self::FILE_WEBP_MIME_TYPE,
        self::FILE_GIF_MIME_TYPE,
        self::FILE_PNG_MIME_TYPE,
        self::FILE_BMP_MIME_TYPE,
    ];

    public const array UPLOAD_MIME_TYPES = [
        self::FILE_JPG_MIME_TYPE,
        self::FILE_JPEG_MIME_TYPE,
        self::FILE_WEBP_MIME_TYPE,
        self::FILE_PNG_MIME_TYPE,
    ];
}
