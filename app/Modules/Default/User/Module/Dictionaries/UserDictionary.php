<?php

declare(strict_types=1);

namespace Default\User\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;

class UserDictionary extends AbstractDictionary
{
    public const string TABLE = 'users';

    public const string TABLE_STATUS = 'user_statuses';

    public const string TABLE_LOG = 'user_logs';

    public const string MORPH_ALIAS = 'user';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'user_id';

    public const string FIELD_EMAIL = 'email';

    public const string FIELD_PHONE = 'phone';

    public const string FIELD_FIRSTNAME = 'firstname';

    public const string FIELD_MIDDLENAME = 'middlename';

    public const string FIELD_LASTNAME = 'lastname';

    public const string FIELD_FULLNAME = 'fullname';

    public const string FIELD_SLICENAME = 'slicename';

    public const string FIELD_DISPLAYNAME = 'displayname';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // MEDIA

    public const string MEDIA_IMAGE_AVATAR_COLLECTION = 'user-image-avatar';

    public const array MEDIA_IMAGE_AVATAR_MIME_TYPES = ImageMediaDictionary::ALLOWED_MIME_TYPES;

    public const string MEDIA_IMAGE_AVATAR_NOT_FOUND = '/user/image-avatar_notFound.jpg';

    public const string MEDIA_IMAGE_AVATAR_NORMALIZED = 'user-image-avatar_normalized';

    public const int MEDIA_IMAGE_AVATAR_NORMALIZED_WIDTH = 400;

    public const int MEDIA_IMAGE_AVATAR_NORMALIZED_HEIGHT = self::MEDIA_IMAGE_AVATAR_NORMALIZED_WIDTH;

    public const int MEDIA_IMAGE_AVATAR_NORMALIZED_QUALITY = 100;

    public const string MEDIA_IMAGE_AVATAR_NORMALIZED_NOT_FOUND = '/user/image-avatar_notFound_normalized.jpg';

    public const string MEDIA_IMAGE_AVATAR_THUMB = 'user-image-avatar_thumb';

    public const int MEDIA_IMAGE_AVATAR_THUMB_WIDTH = 100;

    public const int MEDIA_IMAGE_AVATAR_THUMB_HEIGHT = self::MEDIA_IMAGE_AVATAR_THUMB_WIDTH;

    public const int MEDIA_IMAGE_AVATAR_THUMB_QUALITY = 85;

    public const string MEDIA_IMAGE_AVATAR_THUMBS_NOT_FOUND = '/user/image-avatar_notFound_thumb.jpg';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    // CACHE

    public const string CACHE_IMAGE_AVATAR_PATTERN = 'user-%s-image-avatar';
}
