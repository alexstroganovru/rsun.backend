<?php

declare(strict_types=1);

namespace Default\Url\Module\Services;

use Default\Url\Module\Services\Contracts\UrlServiceContract;

final class UrlServiceFactory
{
    public function make(): UrlServiceContract
    {
        return new UrlService(UrlManager::repository());
        /*
        return app()->make(UrlServiceContract::class, ['repository' => UrlManager::repository()]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
