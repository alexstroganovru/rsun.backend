<?php

declare(strict_types=1);

namespace Default\Page\Module\Services;

use Default\Page\Module\Entities\Page;
use Default\Page\Module\Services\Contracts\PageServiceContract;

final class PageServiceFactory
{
    private Page $page;

    public function withModel(Page $page): self
    {
        $this->page = $page;

        return $this;
    }

    public function make(): PageServiceContract
    {
        return new PageService($this->page, PageManager::repository());
        /*
        return app()->make(PageServiceContract::class, [
            'user' => $this->user,
            'repository' => PageManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
