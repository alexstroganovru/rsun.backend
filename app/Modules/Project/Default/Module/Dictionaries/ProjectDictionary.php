<?php

declare(strict_types=1);

namespace Project\Default\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;

class ProjectDictionary extends AbstractDictionary
{
    public const string TABLE = 'projects';

    public const string TABLE_STATUS = 'project_statuses';

    public const string TABLE_LOG = 'project_logs';

    public const string MORPH_ALIAS = 'project';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'project_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_DATABASE = 'database';

    public const string FIELD_DOMAIN = 'domain';

    public const string FIELD_SSL = 'ssl';

    public const string FIELD_TEMPLATE = 'template';

    public const string FIELD_INDEX_PAGE_ID = 'page_index_id';

    public const string FIELD_ERROR_PAGE_ID = 'page_error_id';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // MEDIA

    public const string MEDIA_IMAGE_LOGO_COLLECTION = 'project-image-logo';

    public const array MEDIA_IMAGE_LOGO_MIME_TYPES = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public const string MEDIA_IMAGE_LOGO_NOT_FOUND = '/project/image-logo_notFound.jpg';

    public const string MEDIA_IMAGE_LOGO_NORMALIZED = 'project-image-logo_normalized';

    public const int MEDIA_IMAGE_LOGO_NORMALIZED_QUALITY = 100;

    public const string MEDIA_IMAGE_LOGO_NORMALIZED_NOT_FOUND = '/project/image-logo_notFound_normalized.jpg';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_MANY_BASKETS = 'project_many_baskets';

    public const string RELATIONSHIP_MANY_ORDERS = 'project_many_orders';

    // CACHE

    public const string CACHE_PROJECT_PATTERN = 'project-%s';

    public const string CACHE_IMAGE_LOGO_PATTERN = 'project-%s-image-logo';
}
