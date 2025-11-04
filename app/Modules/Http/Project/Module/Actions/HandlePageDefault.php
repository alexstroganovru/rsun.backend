<?php

declare(strict_types=1);

namespace Http\Project\Module\Actions;

use App\View\Components\Breadcrumbs\BreadcrumbData;
use App\View\Components\Breadcrumbs\BreadcrumbElementData;
use App\View\Components\SeoMeta\SeoMetaData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
use Http\Project\Module\Http\Responses\PageDefault\PageDefaultResponse;
use Spatie\LaravelData\DataCollection;

final class HandlePageDefault extends AbstractAction
{
    public function __construct(
        public readonly Page $page,
    ) {
        parent::__construct();
    }

    public function handle(): PageDefaultResponse
    {
        return PageDefaultResponse::from([
            'componentList' => $this->handleComponentList(),

            'seo' => $this->handleSeo(),
            'breadcrumb' => $this->handleBreadcrumbs(),
        ]);
    }

    private function handleComponentList(): ?PageComponentListResponse
    {
        if ($this->page->componentList->isEmpty()) {
            return null;
        }

        return new PageComponentListResponse(
            data: PageComponentResponse::collect(
                $this->page->componentList
                    ->map(static fn (PageComponent $component) => PageComponentResponse::fromEntity($component)),
                DataCollection::class
            ),
            count: $this->page->componentList->count()
        );
    }

    private function handleBreadcrumbs(): ?BreadcrumbData
    {
        if ($this->page->breadcrumbs === null) {
            return null;
        }

        return new BreadcrumbData(
            breadcrumbs: BreadcrumbElementData::collect(
                $this->page->breadcrumbs
                    ->map(static fn (Page $page) => BreadcrumbElementData::from([
                        'title' => $page->title,
                        'href' => $page->endpoint,
                    ]))
                    ->add(BreadcrumbElementData::from(['title' => $this->page->title])),
                DataCollection::class
            ),
            previousLink: $this->page->breadcrumbs->last()?->endpoint,
        );
    }

    private function handleSeo(): ?SeoMetaData
    {
        if ($this->page->seo === null) {
            return null;
        }

        return SeoMetaData::from([
            'title' => $this->page->seo->title,
            'description' => $this->page->seo->description,
            'keywords' => $this->page->seo->keywords,
        ]);
    }
}
