<?php

declare(strict_types=1);

namespace Default\Page\Module\Services;

use Default\Page\Module\Actions\Page\CreatePageAction;
use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Default\Page\Module\Repositories\PageComponentRepository;
use Default\Page\Module\Repositories\PageRepository;
use Default\Page\Module\Services\Contracts\PageServiceContract;

final class PageManager
{
    public static function byNew(CreatePageData $data): PageServiceContract
    {
        return self::service((new CreatePageAction($data))->handle());
    }

    // ---

    public static function service(Page $page): PageServiceContract
    {
        return self::factory()
            ->withModel($page)
            ->make();
    }

    public static function repository(): PageRepositoryContract
    {
        return new PageRepository(
            component: new PageComponentRepository()
        );
        // return app()->make(PageRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): PageServiceFactory
    {
        return new PageServiceFactory();
    }
}
