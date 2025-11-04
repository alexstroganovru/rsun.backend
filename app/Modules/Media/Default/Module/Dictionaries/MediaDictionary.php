<?php

declare(strict_types=1);

namespace Media\Default\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;

class MediaDictionary extends AbstractDictionary
{
    public const string TABLE = 'media';

    // COLLECTION

    public const ?string DEFAULT_DISK = null;

    public const string DEFAULT_IMAGE_COLLECTION = 'media-default';

    public const string DEFAULT_IMAGE_GALLERY_COLLECTION = 'media_gallery-default';

    // FIELD

    public const string FIELD_COLLECTION_NAME = 'collection_name';

    public const string FIELD_NAME = 'name';

    public const string FIELD_FILE_NAME = 'file_name';

    public const string FIELD_FILE_MIME_TYPE = 'mime_type';

    public const string FIELD_FILE_SIZE = 'size';

    public const string FIELD_DISK = 'disk';

    public const string FIELD_CONVERSIONS_DISK = 'conversions_disk';

    public const string FIELD_MANIPULATIONS = 'manipulations';

    public const string FIELD_CUSTOM_PROPERTIES = 'custom_properties';

    public const string FIELD_GENERATED_CONVERSIONS = 'generated_conversions';

    public const string FIELD_RESPONSIVE_IMAGES = 'responsive_images';

    public const string FIELD_ORDER_COLUMN = 'order_column';

    // FILE

    public const string FILE_HTML_EXTENSION = 'html';

    public const string FILE_HTML_MIME_TYPE = 'text/html';

    public const string FILE_TXT_EXTENSION = 'txt';

    public const string FILE_TXT_MIME_TYPE = 'text/plain';

    public const string FILE_MD_EXTENSION = 'md';

    public const string FILE_MD_MIME_TYPE = 'text/markdown';

    public const string FILE_EXE_EXTENSION = 'exe';

    public const string FILE_EXE_MIME_TYPE = 'application/x-msdownload';

    // MIME TYPE

    public const array ALLOWED_MIME_TYPES = [
        self::FILE_TXT_MIME_TYPE,
        self::FILE_MD_MIME_TYPE,

        ...ImageMediaDictionary::ALLOWED_MIME_TYPES,
    ];

    public const array UPLOAD_MIME_TYPES = [
        ...ImageMediaDictionary::UPLOAD_MIME_TYPES,
    ];
}
