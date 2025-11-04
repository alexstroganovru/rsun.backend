<?php

declare(strict_types=1);

namespace Media\Image\Module\Entities;

use App\Models\Traits\HasAlias;
use Media\Default\Module\Entities\Media;
use Media\Image\Module\Dictionaries\ImageMediaDictionary;

/**
 * @mixin IdeHelperImageMedia
 */
class ImageMedia extends Media
{
    use HasAlias;

    public const string MORPH_ALIAS = ImageMediaDictionary::MORPH_ALIAS;
}
