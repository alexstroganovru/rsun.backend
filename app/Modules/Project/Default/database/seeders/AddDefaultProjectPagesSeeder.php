<?php

declare(strict_types=1);

namespace Project\Default\Database\Seeders;

use App\Dictionaries\ModelDictionary;
use Arr;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Category\ComponentCategory;
use Default\Component\Module\Entities\Multi\ComponentMulti;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Subpage\ComponentSubpage;
use Default\Component\Module\Entities\Text\ComponentText;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Services\UrlService;
use Illuminate\Database\Seeder;
use InvalidArgumentException;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Throwable;

class AddDefaultProjectPagesSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $projects = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File pages.json - not found');
            return;
        }

        collect($projects)->each(function (array $projectData): void {
            $pages = Arr::get($projectData, 'pages', []);
            if ($domain = Arr::get($projectData, ProjectDictionary::FIELD_DOMAIN)) {
                $project = Project::query()->domain($domain)->first();

                ! blank($pages) && $project && $this->addPages($project, $pages);
            }
        });
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/pages.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data, ?Page $parent): array
    {
        $data[PageDictionary::FIELD_PARENT_ID] = $parent?->getKey();

        $slug = Arr::get($data, UrlDictionary::FIELD_SLUG, str($data['title'])->slug()->toString());
        $seo = Arr::get($data, SeoDictionary::RELATIONSHIP_SEO, []);
        $menu = Arr::get($data, 'menu', []);
        $children = Arr::get($data, ModelDictionary::FIELD_CHILDREN, []);
        $components = Arr::get($data, 'components', []);

        unset(
            $data[ModelDictionary::FIELD_CHILDREN],
            $data['menu'],
            $data[SeoDictionary::RELATIONSHIP_SEO],
            $data[UrlDictionary::FIELD_SLUG],
            $data['components']
        );

        return [$data, $slug, $seo, $menu, $children, $components];
    }

    // ---

    private function addPages(Project $project, array $pages, ?Page $parent = null): void
    {
        collect($pages)->each(function (array $pageData) use ($project, $parent): void {
            [$pageData, $slug, $seo, $menu, $children, $components] = $this->handleData($pageData, $parent);

            $page = $this->createPage($project, $pageData, $seo, $slug, $parent);

            ! blank($components) && $this->addComponents($page, $components);

            ! blank($menu) && $this->addMenu($project, $page, $menu);

            ! blank($children) && $this->addPages($project, $children, $page);
        });
    }

    private function createPage(
        Project $project,
        array $pageData,
        array $seo,
        string $slug,
        ?Page $parent = null
    ): Page {
        /** @var Page $page */
        $page = $project->pageList()->create($pageData);

        $page->seo()->create([
            SeoDictionary::FIELD_TITLE => $page->title,
            ...(! blank($seo) ? $seo : []),
        ]);

        $slug && $page->url()->create([
            UrlDictionary::FIELD_SLUG => $slug,
            UrlDictionary::FIELD_PATH => $parent?->endpoint.'/'.$slug,
        ]);
        $slug === 'index.html' && $project->update([ProjectDictionary::FIELD_INDEX_PAGE_ID => $page->getKey()]);
        $slug === '404.html' && $project->update([ProjectDictionary::FIELD_ERROR_PAGE_ID => $page->getKey()]);

        $page->forceFill([PageDictionary::FIELD_STATUS => PageStatusEnum::ONLINE])->save();

        return $page;
    }

    // ---

    private function addComponents(Page $page, array $components): void
    {
        collect($components)->each(function (array $componentData) use ($page): void {
            $type = ComponentTypeEnum::fromSlug(Arr::get($componentData, ComponentDictionary::FIELD_TYPE));
            $parentId = Arr::get($componentData, ComponentDictionary::FIELD_PARENT_ID);
            unset($componentData[ComponentDictionary::FIELD_TYPE], $componentData[ComponentDictionary::FIELD_PARENT_ID]);

            $pageComponent = $page->component()->create([
                ComponentDictionary::FIELD_TYPE => $type,
                ComponentDictionary::FIELD_PARENT_ID => $parentId,
            ]);

            match ($type) {
                ComponentTypeEnum::MULTI => $component = $this->addComponentMultiComponent($componentData, $page, $pageComponent),

                ComponentTypeEnum::SUBPAGE => $component = $this->addComponentSubpage($componentData),
                ComponentTypeEnum::TEXT => $component = $this->addComponentText($componentData),
                ComponentTypeEnum::BANNER => $component = $this->addComponentBanner($componentData),

                ComponentTypeEnum::CATEGORY => $component = $this->addComponentCategory($componentData, $page),

                ComponentTypeEnum::SLIDER => $component = $this->addComponentSlider($componentData),

                default => throw new InvalidArgumentException('Component type not implemented'),
            };

            $pageComponent->forceFill([
                ComponentDictionary::FIELD_RELATION_ID => $component->getKey(),
                PageComponentDictionary::FIELD_STATUS => PageComponentStatusEnum::ONLINE,
            ])->save();
        });
    }

    private function addComponentMultiComponent(array $componentData, Page $page, PageComponent $pageComponent): ComponentMulti
    {
        $components = Arr::get($componentData, 'components', []);
        unset($componentData['components']);

        ! blank($components) && $this->addComponents(
            $page,
            collect($components)->map(static fn (array $componentData) => [
                ...$componentData,
                ComponentDictionary::FIELD_PARENT_ID => $pageComponent->getKey(),
            ])->toArray()
        );

        return ComponentMulti::query()->create($componentData);
    }

    private function addComponentSubpage(array $componentData): ComponentSubpage
    {
        return ComponentSubpage::query()->create($componentData);
    }

    private function addComponentText(array $componentData): ComponentText
    {
        return ComponentText::query()->create($componentData);
    }

    private function addComponentBanner(array $componentData): ComponentBanner
    {
        $banners = Arr::get($componentData, 'banners', []);
        unset($componentData['banners']);

        /** @var ComponentBanner $banner */
        $banner = ComponentBanner::query()->create($componentData);

        if (! app()->isProduction()) {
            ! blank($banners) && collect($banners)
                ->each(static fn (array $bannerData) => $banner->bannerList()->create($bannerData));
        }

        return $banner;
    }

    private function addComponentCategory(array $componentData, Page $page): ComponentCategory
    {
        $categoryTitle = Arr::get($componentData, CategoryDictionary::FIELD_TITLE);
        $categoryTitleArray = explode('::', $categoryTitle);

        if (count($categoryTitleArray) === 1) {
            $category = Category::query()
                ->where(CategoryDictionary::FIELD_TITLE, $categoryTitle)
                ->with([
                    CategoryDictionary::RELATIONSHIP_PRODUCT_LIST => static fn ($query) => $query
                        ->whereNull(ProductDictionary::FIELD_PARENT_ID)->with(ModelDictionary::FIELD_CHILDREN),
                ])
                ->firstOrFail();
        } else {
            /** @var Category $parentCategory */
            $parentCategory = Category::query()->where(CategoryDictionary::FIELD_TITLE, $categoryTitleArray[0])->firstOrFail();

            $category = Category::query()
                ->where(CategoryDictionary::FIELD_TITLE, $categoryTitleArray[1])
                ->where(CategoryDictionary::FIELD_PARENT_ID, $parentCategory->getKey())
                ->with([
                    CategoryDictionary::RELATIONSHIP_PRODUCT_LIST => static fn ($query) => $query
                        ->whereNull(ProductDictionary::FIELD_PARENT_ID)->with(ModelDictionary::FIELD_CHILDREN),
                ])
                ->firstOrFail();
        }

        $category->productList->each(function (Product $product) use ($page): void {
            $projectProduct = $this->addComponentCategoryProduct($page, $product);

            if ($product->children->isNotEmpty()) {
                $product->children->each(function (Product $product) use ($page, $projectProduct): void {
                    $this->addComponentCategoryProduct($page, $product, $projectProduct);
                });
            }
        });

        return ComponentCategory::query()->create([CategoryDictionary::FIELD_RELATION_ID => $category->getKey()]);
    }

    private function addComponentCategoryProduct(
        Page $page,
        Product $product,
        ?ProjectProduct $parent = null
    ): ProjectProduct {
        $projectProduct = ($parent === null ? ProjectProduct::query() : $parent->children())->create([
            ProjectDictionary::FIELD_RELATION_ID => $page->getProjectId(),
            PageDictionary::FIELD_RELATION_ID => $page->getKey(),

            ProductDictionary::FIELD_RELATION_ID => $product->getKey(),

            ProjectProductDictionary::FIELD_PRICE => $product->price,
            ProjectProductDictionary::FIELD_MINIMAL => $product->minimal,
        ]);

        $slug = str($product->title)->slug()->toString().UrlService::STOP_EXTENSION;
        $projectProduct->url()->create([
            UrlDictionary::FIELD_PARENT_ID => $page->getKey(),

            UrlDictionary::FIELD_SLUG => $slug,
            UrlDictionary::FIELD_PATH => $page->endpoint.'/'.$slug,
        ]);

        $projectProduct->seo()->create([SeoDictionary::FIELD_TITLE => $product->title]);

        $projectProduct->forceFill([ProjectProductDictionary::FIELD_STATUS => ProjectProductStatusEnum::ONLINE])->save();

        return $projectProduct;
    }

    private function addComponentSlider(array $componentData): ComponentSlider
    {
        $slides = Arr::get($componentData, 'slides', []);
        unset($componentData['slides']);

        /** @var ComponentSlider $slider */
        $slider = ComponentSlider::query()->create($componentData);

        if (! app()->isProduction()) {
            ! blank($slides) && collect($slides)
                ->each(static fn (array $slideData) => $slider->slideList()->create($slideData));
        }

        return $slider;
    }

    // ---

    private function addMenu(Project $project, Page $page, array $menu): void
    {
        collect($menu)->each(function (string $menuSlug) use ($project, $page): void {
            /** @var ProjectMenu $menu */
            $menu = $project->menuList()->where(UrlDictionary::FIELD_SLUG, $menuSlug)->first();

            $menu && $this->addMenuElement($menu, $page);
        });
    }

    private function addMenuElement(ProjectMenu $menu, Page $page): void
    {
        $data = [
            ModelDictionary::FIELD_MORPH_ID => $page->getKey(),
            ModelDictionary::FIELD_MORPH_TYPE => $page->getMorphClass(),

            ProjectMenuElementDictionary::FIELD_TITLE => $page->title,
        ];

        if (! $page->isRoot()) {
            $parent = $menu->elementList()
                ->where(ModelDictionary::FIELD_MORPH_TYPE, Page::MORPH_ALIAS)
                ->where(ModelDictionary::FIELD_MORPH_ID, $page->getParentKey())
                ->first();

            $parent && $data[ProjectMenuElementDictionary::FIELD_PARENT_ID] = $parent->getKey();
        }

        $menu->elementList()->create($data);
    }
}
