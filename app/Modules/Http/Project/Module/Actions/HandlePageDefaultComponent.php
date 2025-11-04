<?php

declare(strict_types=1);

namespace Http\Project\Module\Actions;

use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Banner\ComponentBannerElement;
use Default\Component\Module\Entities\Category\ComponentCategory;
use Default\Component\Module\Entities\Multi\ComponentMulti;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Slider\ComponentSliderSlide;
use Default\Component\Module\Entities\Subpage\ComponentSubpage;
use Default\Component\Module\Entities\Text\ComponentText;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Http\Project\Module\Data\ShowProjectProductListInPageData;
use Http\Project\Module\Exceptions\PageComponentTypeNotImplemented;
use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Banner\ComponentBannerContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Banner\ComponentBannerElementListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Banner\ComponentBannerElementResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryProductListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryProductResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Multi\ComponentMultiContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Slider\ComponentSliderContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Slider\ComponentSliderSlideListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Slider\ComponentSliderSlideResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpageContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpagePageListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpagePageResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Text\ComponentTextContentResponse;
use Project\Product\Module\Entities\ProjectProduct;
use Spatie\LaravelData\DataCollection;

final class HandlePageDefaultComponent extends AbstractAction
{
    public function __construct(
        public readonly PageComponent $pageComponent,
    ) {
        parent::__construct();
    }

    public function handle(): ?AbstractPageComponentContentResponse
    {
        return match ($this->pageComponent->type) {
            ComponentTypeEnum::MULTI => $this->contentMultiComponent(),

            ComponentTypeEnum::SUBPAGE => $this->contentSubpage(),
            ComponentTypeEnum::TEXT => $this->contentText(),
            ComponentTypeEnum::BANNER => $this->contentBanner(),

            ComponentTypeEnum::CATEGORY => $this->contentCategory(),

            ComponentTypeEnum::SLIDER => $this->contentSlider(),

            default => throw new PageComponentTypeNotImplemented(),
        };
    }

    private function contentMultiComponent(): ?ComponentMultiContentResponse
    {
        /** @var ComponentMulti $componentMulti */
        $componentMulti = $this->pageComponent->component;
        if ($componentMulti === null) {
            return null;
        }

        $pageComponentList = $this->repository->byPage()
            ->getPageComponentChildrenListByPageComponentId($this->pageComponent->getKey());
        if ($pageComponentList->isEmpty()) {
            return null;
        }

        return ComponentMultiContentResponse::from([
            'componentList' => new PageComponentListResponse(
                data: PageComponentResponse::collect(
                    $pageComponentList
                        ->map(static fn (PageComponent $pageComponent) => PageComponentResponse::fromEntity($pageComponent)),
                    DataCollection::class
                ),
                count: $pageComponentList->count()
            ),
            'template' => $componentMulti->template,
        ]);
    }

    private function contentSubpage(): ?ComponentSubpageContentResponse
    {
        /** @var ComponentSubpage $componentSubpage */
        $componentSubpage = $this->pageComponent->component;
        if ($componentSubpage === null) {
            return null;
        }

        $pageList = $this->repository->byPage()->getPageChildrenListByPageId($this->pageComponent->getPageId());
        if ($pageList->isEmpty()) {
            return null;
        }

        return ComponentSubpageContentResponse::from([
            'pageList' => new ComponentSubpagePageListResponse(
                data: ComponentSubpagePageResponse::collect(
                    $pageList->map(static fn (Page $page) => ComponentSubpagePageResponse::fromEntity($page)),
                    DataCollection::class
                ),
                count: $pageList->count()
            ),
            'template' => $componentSubpage->template,
        ]);
    }

    private function contentText(): ?ComponentTextContentResponse
    {
        /** @var ComponentText $componentText */
        $componentText = $this->pageComponent->component;
        if ($componentText === null) {
            return null;
        }

        if ($componentText->title === null && $componentText->text === null) {
            return null;
        }

        return ComponentTextContentResponse::fromEntity($componentText);
    }

    private function contentBanner(): ?ComponentBannerContentResponse
    {
        /** @var ComponentBanner $componentBanner */
        $componentBanner = $this->pageComponent->component;
        if ($componentBanner === null) {
            return null;
        }

        $bannerList = $this->repository->byPage()->getBannerElementListByComponent($componentBanner);
        if ($bannerList->isEmpty()) {
            return null;
        }

        return ComponentBannerContentResponse::from([
            'bannerList' => new ComponentBannerElementListResponse(
                data: ComponentBannerElementResponse::collect(
                    $bannerList
                        ->map(static fn (ComponentBannerElement $slide) => ComponentBannerElementResponse::fromEntity($slide)),
                    DataCollection::class
                ),
                count: $bannerList->count()
            ),
            'template' => $componentBanner->template,
        ]);
    }

    private function contentCategory(): ?ComponentCategoryContentResponse
    {
        /** @var ComponentCategory $componentCategory */
        $componentCategory = $this->pageComponent->component;
        if ($componentCategory === null) {
            return null;
        }

        $productList = $this->repository->byPage()->getProductListByPageId(
            $this->pageComponent->getPageId(),
            ShowProjectProductListInPageData::from(['perPage' => $componentCategory->per_page])
        );
        if ($productList->isEmpty()) {
            return null;
        }

        return ComponentCategoryContentResponse::from([
            'productList' => new ComponentCategoryProductListResponse(
                data: ComponentCategoryProductResponse::collect(
                    $productList
                        ->map(static fn (ProjectProduct $projectProduct) => ComponentCategoryProductResponse::fromEntity($projectProduct)),
                    DataCollection::class
                ),
                count: $productList->count()
            ),
            'template' => $componentCategory->template,
        ]);
    }

    private function contentSlider(): ?ComponentSliderContentResponse
    {
        /** @var ComponentSlider $componentSlider */
        $componentSlider = $this->pageComponent->component;
        if ($componentSlider === null) {
            return null;
        }

        $slideList = $this->repository->byPage()->getSliderSlideListByComponent($componentSlider);
        if ($slideList->isEmpty()) {
            return null;
        }

        return ComponentSliderContentResponse::from([
            'slideList' => new ComponentSliderSlideListResponse(
                data: ComponentSliderSlideResponse::collect(
                    $slideList
                        ->map(static fn (ComponentSliderSlide $slide) => ComponentSliderSlideResponse::fromEntity($slide)),
                    DataCollection::class
                ),
                count: $slideList->count()
            ),
            'template' => $componentSlider->template,
        ]);
    }
}
