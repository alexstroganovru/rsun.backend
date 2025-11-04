<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;

class BrandDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_brands';

    public const string TABLE_STATUS = 'shop_brand_statuses';

    public const string TABLE_LOG = 'shop_brand_logs';

    public const string MORPH_ALIAS = 'brand';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'brand_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // MEDIA

    public const string MEDIA_IMAGE_LOGO_COLLECTION = 'brand-image-logo';

    public const array MEDIA_IMAGE_LOGO_MIME_TYPES = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public const string MEDIA_IMAGE_LOGO_NOT_FOUND = '/brand/image-logo_notFound.jpg';

    public const string MEDIA_IMAGE_LOGO_NORMALIZED = 'brand-image-logo_normalized';

    public const int MEDIA_IMAGE_LOGO_NORMALIZED_QUALITY = 100;

    public const string MEDIA_IMAGE_LOGO_NORMALIZED_NOT_FOUND = '/brand/image-logo_notFound_normalized.jpg';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_SELF_LIST = 'brandList';

    // CACHE

    public const string CACHE_BRAND_PATTERN = 'brand-%s';

    public const string CACHE_IMAGE_LOGO_PATTERN = 'brand-%s-image-logo';
}
