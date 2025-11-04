<?php

declare(strict_types=1);

namespace Default\Url\Module\Services;

use Default\Url\Module\Repositories\Contracts\UrlRepositoryContract;
use Default\Url\Module\Repositories\UrlRepository;
use Default\Url\Module\Services\Contracts\UrlServiceContract;

final class UrlManager
{
    public static function service(): UrlServiceContract
    {
        return self::factory()->make();
    }

    public static function repository(): UrlRepositoryContract
    {
        return new UrlRepository();
        // return app()->make(UrlRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): UrlServiceFactory
    {
        return new UrlServiceFactory();
    }
}
