<?php

declare(strict_types=1);

namespace Project\Default\Module\Services\Contracts;

use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Entities\Page;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Data\Order\GetProjectOrderData;
use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Data\Project\UpdateProjectData;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\GetProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Services\Contracts\ProjectMenuServiceContract;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Services\Contracts\ProjectProductServiceContract;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Module\Entities\Order;
use Shop\Product\Module\Entities\Product;

interface ProjectServiceContract
{
    public function get(): Project;

    public function set(Project $project): self;

    public function refresh(): self;

    public function update(UpdateProjectData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusProjectData $data, bool $refresh = false): self;

    // ---

    public function getMenu(GetProjectMenuData $data): ProjectMenu;

    public function addMenu(CreateProjectMenuData $data): ProjectMenu;

    public function menu(ProjectMenu $projectMenu): ProjectMenuServiceContract;

    public function addPage(CreatePageData $data): Page;

    public function page(Page $page): ProjectPageServiceContract;

    public function addProduct(CreateProjectProductData $data): ProjectProduct;

    public function attachProduct(Product $product, AttachProjectProductData $data): ProjectProduct;

    public function product(ProjectProduct $projectProduct): ProjectProductServiceContract;

    public function getBasket(GetProjectBasketData $data): Basket;

    public function basket(Basket $basket): ProjectBasketServiceContract;

    public function createOrderByBasket(Basket $basket, CreateProjectOrderByBasketData $data): Order;

    public function getOrder(GetProjectOrderData $data): Order;

    public function order(Order $order): ProjectOrderServiceContract;
}
