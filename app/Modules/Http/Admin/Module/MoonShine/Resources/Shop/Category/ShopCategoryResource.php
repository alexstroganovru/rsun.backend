<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Category;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\ShopSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Shop\AbstractShopResource;
use Illuminate\Pagination\LengthAwarePaginator;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;

#[Icon('tag')]
#[Group('admin.pages.shop.title', 'shopping-bag', translatable: true)]
#[Order(1)]
#[SkipMenu]
final class ShopCategoryResource extends AbstractShopResource
{
    public string $model = Category::class;

    public SubgroupEnumContract|ShopSubgroupEnum $subgroup = ShopSubgroupEnum::CATEGORY;

    protected function queryItemList(): LengthAwarePaginator
    {
        return $this->getService()->getCategoryList();
    }

    protected function queryItem(): Category
    {
        return $this->getService()->getCategory($this->getItemID());
    }

    protected function queryCreateItem(array $data): Category
    {
        return $this->getService()->addCategory(CreateCategoryData::from($data));
    }

    protected function queryUpdateItem(array $data): Category
    {
        $category = $this->getService()->getCategory($this->getItemID());

        return $this->getService()->category($category)->update(UpdateCategoryData::from($data));
    }

    protected function queryDeleteItem(): void
    {
        $category = $this->getService()->getCategory($this->getItemID());

        $this->getService()->category($category)->delete();
    }
}
