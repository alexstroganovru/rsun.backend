<?php

declare(strict_types=1);

namespace Media\Default\Module\Services;

use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Repositories\Contracts\MediaRepositoryContract;
use Media\Default\Module\Repositories\MediaRepository;
use Media\Default\Module\Services\Contracts\MediaServiceContract;

final class MediaManager
{
    public static function service(HasMedia $entity): MediaServiceContract
    {
        return self::factory()
            ->withModel($entity)
            ->make();
    }

    public static function repository(): MediaRepositoryContract
    {
        return new MediaRepository();
        // return app()->make(MediaRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): MediaServiceFactory
    {
        return new MediaServiceFactory();
    }
}
