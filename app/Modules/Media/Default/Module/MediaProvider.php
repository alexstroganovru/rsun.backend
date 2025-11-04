<?php

declare(strict_types=1);

namespace Media\Default\Module;

use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Services\Contracts\ImageMediaServiceContract;
use Media\Image\Module\Services\ImageMediaManager;

final class MediaProvider
{
    public static function image(HasMedia $entity): ImageMediaServiceContract
    {
        return ImageMediaManager::service($entity);
    }
}
