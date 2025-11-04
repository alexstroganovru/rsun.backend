<?php

declare(strict_types=1);

namespace Media\Image\Module\Services;

use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Services\Contracts\ImageMediaServiceContract;

final class ImageMediaManager
{
    public static function service(HasMedia $entity): ImageMediaServiceContract
    {
        return self::factory()
            ->withModel($entity)
            ->make();
    }

    // ---

    private static function factory(): ImageMediaServiceFactory
    {
        return new ImageMediaServiceFactory();
    }
}
