<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\Page;

use DB;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;
use Default\Seo\Module\Services\SeoManager;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Services\Contracts\UrlServiceContract;
use Default\Url\Module\Services\UrlManager;

final class UpdatePageAction extends AbstractPageAction
{
    private UrlServiceContract $url;

    private SeoServiceContract $seo;

    public function __construct(
        public Page $page,
        public UpdatePageData $data
    ) {
        parent::__construct($page);

        $this->url = UrlManager::service();
        $this->seo = SeoManager::service();
    }

    public function handle(): void
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->repository->update($this->page, $this->data);

            $this->data->slug !== $this->page->url->slug &&
            $this->url->update($this->page, UpdateUrlData::from([
                ...$this->data->toArray(),
                ...($this->data->parent_id ? [
                    'parent_type' => Page::class, // Page::MORPH_ALIAS // FIXME: NOT IDEAS WHY NOT WORKING
                ] : []),
                'slug' => $this->url->generateSlug($this->data->slug ?? $this->data->title),
            ]));

            $this->data->seo && $this->seo->update($this->page, $this->data->seo);
        });
    }

    public function validate(): void
    {
        parent::validate();

        $this->data->parent_id && ! $this->repository->existsById($this->data->parent_id) &&
        throw new PageParentNotFound();
    }
}
