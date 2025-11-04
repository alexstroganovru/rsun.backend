<?php

declare(strict_types=1);

namespace Http\Project\Module\Repositories\Contracts;

use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Banner\ComponentBannerElement;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Slider\ComponentSliderSlide;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Http\Project\Module\Data\ShowProjectProductListInPageData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Project\Product\Module\Entities\ProjectProduct;

interface ProjectByPageHttpRepositoryContract
{
    /**
     * @return Collection<PageComponent>
     */
    public function getPageComponentChildrenListByPageComponentId(string $pageComponentId): Collection;

    /**
     * @return Collection<Page>
     */
    public function getPageChildrenListByPageId(string $pageId): Collection;

    /**
     * @return LengthAwarePaginator<ProjectProduct>
     */
    public function getProductListByPageId(string $pageId, ShowProjectProductListInPageData $data): LengthAwarePaginator;

    /**
     * @return Collection<ComponentBannerElement>
     */
    public function getBannerElementListByComponent(ComponentBanner $componentBanner): Collection;

    /**
     * @return Collection<ComponentSliderSlide>
     */
    public function getSliderSlideListByComponent(ComponentSlider $componentSlider): Collection;
}
