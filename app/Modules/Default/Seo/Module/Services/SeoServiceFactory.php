<?php

declare(strict_types=1);

namespace Default\Seo\Module\Services;

use Default\Seo\Module\Services\Contracts\SeoServiceContract;

final class SeoServiceFactory
{
    public function make(): SeoServiceContract
    {
        return new SeoService(SeoManager::repository());
        /*
        return app()->make(SeoServiceContract::class, ['repository' => SeoManager::repository()]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
