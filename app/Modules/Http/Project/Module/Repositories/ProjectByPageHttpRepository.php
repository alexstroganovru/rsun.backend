<?php

declare(strict_types=1);

namespace Http\Project\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use Default\Component\Module\Dictionaries\ComponentSliderDictionary;
use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Banner\ComponentBannerElement;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Slider\ComponentSliderSlide;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageStatusEnum;
use Http\Project\Module\Data\ShowProjectProductListInPageData;
use Http\Project\Module\Repositories\Contracts\ProjectByPageHttpRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Enums\ProductStatusEnum;

final readonly class ProjectByPageHttpRepository extends AbstractRepository implements ProjectByPageHttpRepositoryContract
{
    /**
     * @return Collection<PageComponent>
     */
    public function getPageComponentChildrenListByPageComponentId(string $pageComponentId): Collection
    {
        return PageComponent::query()
            ->where(PageComponentDictionary::FIELD_PARENT_ID, $pageComponentId)
            ->defaultOrder()
            ->get();
    }

    /**
     * @return Collection<Page>
     */
    public function getPageChildrenListByPageId(string $pageId): Collection
    {
        return Page::whereDescendantOf($pageId)
            ->where(PageDictionary::FIELD_STATUS, PageStatusEnum::ONLINE)
            ->defaultOrder()
            ->get();
    }

    /**
     * @return LengthAwarePaginator<ProjectProduct>
     */
    public function getProductListByPageId(string $pageId, ShowProjectProductListInPageData $data): LengthAwarePaginator
    {
        $pageIds = Page::whereDescendantOf($pageId, andSelf: true)->pluck(PageDictionary::FIELD_ID);

        return ProjectProduct::query()
            ->whereIn(PageDictionary::FIELD_RELATION_ID, $pageIds)
            ->where(static fn ($query) => $query
                ->where(static fn ($query) => $query
                    ->where(ProjectProductDictionary::FIELD_STATUS, ProjectProductStatusEnum::ONLINE)
                    ->whereHas('product', static fn ($query) => $query->where(ProductDictionary::FIELD_STATUS, ProductStatusEnum::ONLINE))
                )
                ->orWhere(static fn ($query) => $query
                    ->whereHas(
                        ModelDictionary::FIELD_CHILDREN,
                        static fn ($query) => $query->where(ProjectProductDictionary::FIELD_STATUS, ProjectProductStatusEnum::ONLINE)
                    )
                    ->whereHas(
                        'children.product',
                        static fn ($query) => $query->where(ProductDictionary::FIELD_STATUS, ProductStatusEnum::ONLINE)
                    )
                )
            )
            ->whereNull(ProjectProductDictionary::FIELD_PARENT_ID)
            ->with([
                ModelDictionary::FIELD_CHILDREN => static fn ($query) => $query
                    ->where(ProjectProductDictionary::FIELD_STATUS, ProjectProductStatusEnum::ONLINE)
                    ->defaultOrder(),
            ])
            ->defaultOrder()
            ->paginate($data->perPage);
    }

    /**
     * @return Collection<ComponentBannerElement>
     */
    public function getBannerElementListByComponent(ComponentBanner $componentBanner): Collection
    {
        ! $componentBanner->relationLoaded('bannerList') && $componentBanner->load('bannerList');

        return $componentBanner->bannerList;
    }

    /**
     * @return Collection<ComponentSliderSlide>
     */
    public function getSliderSlideListByComponent(ComponentSlider $componentSlider): Collection
    {
        ! $componentSlider->relationLoaded(ComponentSliderDictionary::RELATIONSHIP_SLIDE_LIST) &&
        $componentSlider->load(ComponentSliderDictionary::RELATIONSHIP_SLIDE_LIST);

        return $componentSlider->{ComponentSliderDictionary::RELATIONSHIP_SLIDE_LIST};
    }
}
