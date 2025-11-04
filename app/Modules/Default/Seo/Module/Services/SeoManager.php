<?php

declare(strict_types=1);

namespace Default\Seo\Module\Services;

use Default\Seo\Module\Repositories\Contracts\SeoRepositoryContract;
use Default\Seo\Module\Repositories\SeoRepository;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;

final class SeoManager
{
    public static function service(): SeoServiceContract
    {
        return self::factory()->make();
    }

    public static function repository(): SeoRepositoryContract
    {
        return new SeoRepository();
        // return app()->make(SeoRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): SeoServiceFactory
    {
        return new SeoServiceFactory();
    }
}
