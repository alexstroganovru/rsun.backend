<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\Page;

use DB;
use Default\Page\Module\Actions\AbstractAction;
use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;
use Default\Seo\Module\Services\SeoManager;
use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Services\Contracts\UrlServiceContract;
use Default\Url\Module\Services\UrlManager;

final class CreatePageAction extends AbstractAction
{
    private SeoServiceContract $seo;

    private UrlServiceContract $url;

    public function __construct(public CreatePageData $data)
    {
        parent::__construct();

        $this->seo = SeoManager::service();
        $this->url = UrlManager::service();
    }

    public function handle(): Page
    {
        $this->validate();

        return DB::transaction(function () {
            $page = $this->repository->create($this->data);

            $this->url->create($page, CreateUrlData::from([
                ...$this->data->toArray(),
                ...($this->data->parent_id ? [
                    'parent_type' => Page::class, // Page::MORPH_ALIAS // FIXME: NOT IDEAS WHY NOT WORKING
                ] : []),
                'slug' => $this->url->generateSlug($this->data->slug ?? $this->data->title),
            ]));

            $this->data->seo !== null && $this->seo->create($page, $this->data->seo);

            return $this->repository->load($page, [UrlDictionary::RELATIONSHIP_URL, SeoDictionary::RELATIONSHIP_SEO]);
        });
    }

    public function validate(): void
    {
        $this->data->parent_id && ! $this->repository->existsById($this->data->parent_id) &&
        throw new PageParentNotFound();
    }
}
