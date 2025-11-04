<?php

declare(strict_types=1);

namespace Shop\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Category\Module\Dictionaries\CategoryDictionary;

class ProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_products';

    public const string TABLE_STATUS = 'shop_product_statuses';

    public const string TABLE_LOG = 'shop_product_logs';

    public const string TABLE_MANY_FLAGS = 'shop_product_many_flags';

    public const string MORPH_ALIAS = 'product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'product_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_DESCRIPTION = 'description';

    public const string FIELD_TEMP_DESCRIPTION_FILE = 'temp_file_description';

    public const string FIELD_ARTICLE = 'article';

    public const string FIELD_VARIANT = 'variant';

    public const string FIELD_SPECIFICATION = 'specification';

    public const string FIELD_MINIMAL = 'minimal';

    public const string FIELD_UNIT = 'unit';

    public const string FIELD_PRICE = ModelDictionary::FIELD_PRICE;

    public const string FIELD_CURRENCY = ModelDictionary::FIELD_CURRENCY;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    public const string FIELD_APPENDS_BRAND = self::RELATIONSHIP_BRAND;

    public const string FIELD_APPENDS_FLAG_LIST = self::RELATIONSHIP_FLAG_LIST;

    public const string FIELD_APPENDS_SPECIFICATION_LIST = self::RELATIONSHIP_SPECIFICATION_LIST;

    // MEDIA

    public const ?string MEDIA_DEFAULT_DISK = ImageMediaDictionary::DEFAULT_DISK;

    public const ?string MEDIA_IMAGE_PREVIEW_DEFAULT_DISK = self::MEDIA_DEFAULT_DISK;

    public const string MEDIA_IMAGE_PREVIEW_COLLECTION = 'product-image-preview';

    public const array MEDIA_IMAGE_PREVIEW_MIME_TYPES = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public const string MEDIA_IMAGE_PREVIEW_NOT_FOUND = '/product/image-preview_notFound.jpg';

    public const string MEDIA_IMAGE_PREVIEW_NORMALIZED = 'product-image-preview_normalized';

    public const int MEDIA_IMAGE_PREVIEW_NORMALIZED_WIDTH = 960;

    public const int MEDIA_IMAGE_PREVIEW_NORMALIZED_HEIGHT = 840;

    public const int MEDIA_IMAGE_PREVIEW_NORMALIZED_QUALITY = 100;

    public const string MEDIA_IMAGE_PREVIEW_NORMALIZED_NOT_FOUND = '/product/image-preview_notFound_normalized.jpg';

    public const ?string MEDIA_IMAGE_GALLERY_DEFAULT_DISK = self::MEDIA_DEFAULT_DISK;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION = 'product-image_gallery-default';

    public const array MEDIA_IMAGE_GALLERY_DEFAULT_MIME_TYPES = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_NOT_FOUND = '/product/image_gallery-default_notFound.jpg';

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED = 'product-image_gallery-default_normalized';

    public const int MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_WIDTH = 1920;

    public const int MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_HEIGHT = 1680;

    public const int MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_QUALITY = 100;

    public const string MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_NOT_FOUND =
        '/product/image_gallery-default_notFound_normalized.jpg';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_SELF_LIST = 'productList';

    public const string RELATIONSHIP_BRAND = BrandDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_CATEGORY = CategoryDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_FLAG_LIST = ProductFlagDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_SPECIFICATION_LIST = ProductSpecificationDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_COMPOSITE_LIST = 'compositeList';

    public const string RELATIONSHIP_ORDER_PRODUCT_LIST = 'orderProductList';

    public const string RELATIONSHIP_WAREHOUSE_PRODUCT_LIST = 'warehouseProductList';

    public const string RELATIONSHIP_PROJECT_PRODUCT_LIST = 'projectProductList';

    // CACHE

    public const string CACHE_PRODUCT_PATTERN = 'product-%s';

    public const string CACHE_PRODUCT_FLAG_LIST_PATTERN = 'product-%s-flagList';

    public const string CACHE_PRODUCT_SPECIFICATION_LIST_PATTERN = 'product-%s-specificationList';

    public const string CACHE_IMAGE_PREVIEW_PATTERN = 'product-%s-image-preview';

    public const string CACHE_IMAGE_GALLERY_DEFAULT_PATTERN = 'product-%s-image_gallery-default';
}
