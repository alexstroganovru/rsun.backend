<?php

declare(strict_types=1);

namespace Project\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class ProjectProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'project_products';

    public const string TABLE_STATUS = 'project_product_statuses';

    public const string TABLE_LOG = 'project_product_logs';

    public const string MORPH_ALIAS = 'project_product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'project_product_id';

    public const string FIELD_TITLE = ProductDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = ProductDictionary::FIELD_ANNOTATION;

    public const string FIELD_DESCRIPTION = ProductDictionary::FIELD_DESCRIPTION;

    public const string FIELD_ARTICLE = ProductDictionary::FIELD_ARTICLE;

    public const string FIELD_VARIANT = ProductDictionary::FIELD_VARIANT;

    public const string FIELD_SPECIFICATION = ProductDictionary::FIELD_SPECIFICATION;

    public const string FIELD_MINIMAL = ProductDictionary::FIELD_MINIMAL;

    public const string FIELD_UNIT = ProductDictionary::FIELD_UNIT;

    public const string FIELD_PRICE = ModelDictionary::FIELD_PRICE;

    public const string FIELD_CURRENCY = ModelDictionary::FIELD_CURRENCY;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    public const string FIELD_APPENDS_PRODUCT = self::RELATIONSHIP_PRODUCT;

    // MEDIA

    public const string MEDIA_IMAGE_PREVIEW_COLLECTION =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION;

    public const array MEDIA_IMAGE_PREVIEW_MIME_TYPES =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_MIME_TYPES;

    public const string MEDIA_IMAGE_PREVIEW_NOT_FOUND =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_NOT_FOUND;

    public const string MEDIA_IMAGE_PREVIEW_NORMALIZED =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED;

    public const int MEDIA_IMAGE_PREVIEW_NORMALIZED_WIDTH =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_WIDTH;

    public const int MEDIA_IMAGE_PREVIEW_NORMALIZED_HEIGHT =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_HEIGHT;

    public const int MEDIA_IMAGE_PREVIEW_NORMALIZED_QUALITY =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_QUALITY;

    public const string MEDIA_IMAGE_PREVIEW_NORMALIZED_NOT_FOUND =
        ProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_NOT_FOUND;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION;

    public const array MEDIA_IMAGE_GALLERY_DEFAULT_MIME_TYPES =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_MIME_TYPES;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_NOT_FOUND =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NOT_FOUND;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED;

    public const int MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_WIDTH =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_WIDTH;

    public const int MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_HEIGHT =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_HEIGHT;

    public const int MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_QUALITY =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_QUALITY;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_NOT_FOUND =
        ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_NOT_FOUND;

    // RELATIONSHIP

    public const string RELATIONSHIP_PRODUCT = ProductDictionary::RELATIONSHIP_SELF;

    // CACHE

    public const string CACHE_IMAGE_PREVIEW_PATTERN = 'project_product-%s-image-preview';

    public const string CACHE_IMAGE_GALLERY_DEFAULT_PATTERN = 'project_product-%s-image_gallery-default';
}
