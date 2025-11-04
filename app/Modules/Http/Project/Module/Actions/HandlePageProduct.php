<?php

declare(strict_types=1);

namespace Http\Project\Module\Actions;

use App\View\Components\Breadcrumbs\BreadcrumbData;
use App\View\Components\Breadcrumbs\BreadcrumbElementData;
use App\View\Components\SeoMeta\SeoMetaData;
use Default\Page\Module\Entities\Page;
use Http\Project\Module\Http\Responses\PageProduct\PageProductResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\ProductListResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\ProductResponse;
use Project\Product\Module\Entities\ProjectProduct;
use Spatie\LaravelData\DataCollection;

final class HandlePageProduct extends AbstractAction
{
    public function __construct(
        public readonly ProjectProduct $projectProduct,
    ) {
        parent::__construct();
    }

    public function handle(): PageProductResponse
    {
        return PageProductResponse::from([
            'product' => $this->handleProduct(),

            'siblingList' => $this->handleSiblingList(),

            'seo' => $this->handleSeo(),
            'breadcrumb' => $this->handleBreadcrumbs(),
        ]);
    }

    private function handleProduct(): ProductResponse
    {
        return ProductResponse::fromEntity($this->projectProduct);
    }

    private function handleSiblingList(): ?ProductListResponse
    {
        $siblings = $this->repository->byProduct()->getSiblingListByProjectProduct($this->projectProduct);

        if ($siblings->isEmpty()) {
            return null;
        }

        return new ProductListResponse(
            data: ProductResponse::collect(
                $siblings->map(fn (ProjectProduct $projectProduct) => ProductResponse::fromEntity($projectProduct)),
                DataCollection::class
            ),
            count: $siblings->count()
        );
    }

    private function handleBreadcrumbs(): ?BreadcrumbData
    {
        $breadcrumbs = $this->projectProduct->page->breadcrumbs;

        if ($breadcrumbs === null) {
            return null;
        }

        return new BreadcrumbData(
            breadcrumbs: BreadcrumbElementData::collect(
                $breadcrumbs
                    ->add($this->projectProduct->page)
                    ->map(static fn (Page $page) => BreadcrumbElementData::from([
                        'title' => $page->title,
                        'href' => $page->endpoint,
                    ]))
                    ->add(BreadcrumbElementData::from([
                        'title' => $this->projectProduct->title ?? $this->projectProduct->product->title,
                    ])),
                DataCollection::class
            ),
            previousLink: $this->projectProduct->page->endpoint,
        );
    }

    private function handleSeo(): ?SeoMetaData
    {
        if ($this->projectProduct->seo === null) {
            return null;
        }

        return SeoMetaData::from([
            'title' => $this->projectProduct->seo->title,
            'description' => $this->projectProduct->seo->description,
            'keywords' => $this->projectProduct->seo->keywords,
        ]);
    }
}
