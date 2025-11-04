<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Product;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\ShopSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Shop\AbstractShopResource;
use Http\Admin\Module\MoonShine\Resources\Shop\Product\CrudPage\ShopProductDetailPage;
use Http\Admin\Module\MoonShine\Resources\Shop\Product\CrudPage\ShopProductFormPage;
use Http\Admin\Module\MoonShine\Resources\Shop\Product\CrudPage\ShopProductIndexPage;
use Illuminate\Pagination\LengthAwarePaginator;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

#[Icon('question-mark-circle')]
#[Group('admin.pages.shop.title', 'shopping-bag', translatable: true)]
#[Order(2)]
#[SkipMenu]
final class ShopProductResource extends AbstractShopResource
{
    public string $model = Product::class;

    public SubgroupEnumContract|ShopSubgroupEnum $subgroup = ShopSubgroupEnum::PRODUCT;

    protected string $column = ProductDictionary::FIELD_TITLE;

    protected function pages(): array
    {
        return [
            ShopProductIndexPage::class,
            ShopProductFormPage::class,
            ShopProductDetailPage::class,
        ];
    }

    protected function queryItemList(): LengthAwarePaginator
    {
        return $this->getService()->getProductList();
    }

    protected function queryItem(): Product
    {
        return $this->getService()->getProduct($this->getItemID());
    }

    protected function queryCreateItem(array $data): Product
    {
        return $this->getService()->addProduct(CreateProductData::from($data));
    }

    protected function queryUpdateItem(array $data): Product
    {
        $product = $this->getService()->getProduct($this->getItemID());

        return $this->getService()->product($product)->update(UpdateProductData::from($data));
    }

    protected function queryDeleteItem(): void
    {
        $product = $this->getService()->getProduct($this->getItemID());

        $this->getService()->product($product)->delete();
    }
}
