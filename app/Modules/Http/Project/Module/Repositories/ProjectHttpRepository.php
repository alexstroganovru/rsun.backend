<?php

declare(strict_types=1);

namespace Http\Project\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Url;
use Http\Project\Module\Exceptions\PageNotFound;
use Http\Project\Module\Exceptions\PageTypeNotImplement;
use Http\Project\Module\Repositories\Contracts\ProjectByPageHttpRepositoryContract;
use Http\Project\Module\Repositories\Contracts\ProjectByProductHttpRepositoryContract;
use Http\Project\Module\Repositories\Contracts\ProjectHttpRepositoryContract;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Entities\ProjectProduct;

final readonly class ProjectHttpRepository extends AbstractRepository implements ProjectHttpRepositoryContract
{
    public function __construct(
        public ProjectByPageHttpRepositoryContract $byPage,
        public ProjectByProductHttpRepositoryContract $byProduct,
    ) {}

    public function getIndexPage(Project $project): Page
    {
        return $project->pageIndex()
            ->where(PageDictionary::FIELD_STATUS, PageStatusEnum::ONLINE)
            ->with([
                SeoDictionary::RELATIONSHIP_SEO,
                'componentList' => static fn ($query) => $query->whereNull(PageComponentDictionary::FIELD_PARENT_ID),
            ])
            ->first() ?? throw new PageNotFound();
    }

    public function getErrorPage(Project $project): Page
    {
        return $project->pageError()
            ->where(PageDictionary::FIELD_STATUS, PageStatusEnum::ONLINE)
            ->with([
                SeoDictionary::RELATIONSHIP_SEO,
                'componentList' => static fn ($query) => $query->whereNull(PageComponentDictionary::FIELD_PARENT_ID),
            ])
            ->first() ?? throw new PageNotFound();
    }

    public function getPage(Project $project, string $endpoint): Page|ProjectProduct
    {
        $page = Url::query()->where(UrlDictionary::FIELD_PATH, '/'.$endpoint)
            ->withWhereHas(
                ModelDictionary::FIELD_MORPH,
                static fn ($query) => $query->where(ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
                    ->where(PageDictionary::FIELD_STATUS, PageStatusEnum::ONLINE)
            )
            ->firstOr(static fn () => throw new PageNotFound())
            ->model;

        if ($page instanceof Page) {
            return $page->load([
                'componentList' => static fn ($query) => $query->whereNull(PageComponentDictionary::FIELD_PARENT_ID)
                    ->where(PageComponentDictionary::FIELD_STATUS, PageComponentStatusEnum::ONLINE),
            ]);
        }

        if ($page instanceof ProjectProduct) {
            return $page->load(PageDictionary::RELATIONSHIP_SELF);
        }

        throw new PageTypeNotImplement();
    }

    // ---

    public function byPage(): ProjectByPageHttpRepositoryContract
    {
        return $this->byPage;
    }

    public function byProduct(): ProjectByProductHttpRepositoryContract
    {
        return $this->byProduct;
    }
}
