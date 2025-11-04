<?php

declare(strict_types=1);

namespace Project\Default\Module\Services;

use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Entities\Page;
use Project\Default\Module\Actions\Basket\GetProjectBasketAction;
use Project\Default\Module\Actions\Menu\GetProjectMenuAction;
use Project\Default\Module\Actions\Order\CreateProjectOrderByBasketAction;
use Project\Default\Module\Actions\Page\CreateProjectPageAction;
use Project\Default\Module\Actions\Project\ChangeStatusProjectAction;
use Project\Default\Module\Actions\Project\DeleteProjectAction;
use Project\Default\Module\Actions\Project\UpdateProjectAction;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Data\Order\GetProjectOrderData;
use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Data\Project\UpdateProjectData;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Exceptions\Entity\Order\ProjectOrderNotFound;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Default\Module\Services\Contracts\ProjectBasketServiceContract;
use Project\Default\Module\Services\Contracts\ProjectOrderServiceContract;
use Project\Default\Module\Services\Contracts\ProjectPageServiceContract;
use Project\Default\Module\Services\Contracts\ProjectServiceContract;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\GetProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Services\Contracts\ProjectMenuServiceContract;
use Project\Menu\Module\Services\ProjectMenuManager;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Services\Contracts\ProjectProductServiceContract;
use Project\Product\Module\Services\ProjectProductManager;
use Project\Product\Module\Services\ProjectProductService;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Module\Entities\Order;
use Shop\Product\Module\Entities\Product;

final class ProjectService extends AbstractService implements ProjectServiceContract
{
    private Project $project;

    public function __construct(
        Project $project,
        private readonly ProjectRepositoryContract $repository,
    ) {
        $this->set($project);
    }

    public function get(): Project
    {
        return $this->project;
    }

    public function set(Project $project): self
    {
        $this->project = $this->repository->load($project);

        return $this;
    }

    public function refresh(): self
    {
        $this->project = $this->repository->fresh($this->project);

        return $this;
    }

    public function update(UpdateProjectData $data, bool $refresh = false): self
    {
        (new UpdateProjectAction($this->project, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteProjectAction($this->project))->handle();
    }

    public function changeStatus(ChangeStatusProjectData $data, bool $refresh = false): self
    {
        (new ChangeStatusProjectAction($this->project, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    // ---

    public function getMenu(GetProjectMenuData $data): ProjectMenu
    {
        return (new GetProjectMenuAction($this->project, $data))->handle();
    }

    public function addMenu(CreateProjectMenuData $data): ProjectMenu
    {
        return ProjectMenuManager::byNew($this->project, $data)->get();
    }

    public function menu(ProjectMenu $projectMenu): ProjectMenuServiceContract
    {
        return ProjectMenuManager::service($this->project, $projectMenu);
    }

    // ---

    public function addPage(CreatePageData $data): Page
    {
        return (new CreateProjectPageAction($this->project, $data))->handle();
    }

    public function page(Page $page): ProjectPageServiceContract
    {
        return new ProjectPageService($this->project, $page, $this->repository->page());
    }

    public function addProduct(CreateProjectProductData $data): ProjectProduct
    {
        return ProjectProductManager::byNew($this->project, $data)->get();
    }

    public function attachProduct(Product $product, AttachProjectProductData $data): ProjectProduct
    {
        return ProjectProductManager::byAttach($this->project, $product, $data)->get();
    }

    public function product(ProjectProduct $projectProduct): ProjectProductServiceContract
    {
        return new ProjectProductService($this->project, $projectProduct, $this->repository->product());
    }

    // ---

    public function getBasket(GetProjectBasketData $data): Basket
    {
        return (new GetProjectBasketAction($this->project, $data))->handle();
    }

    public function basket(Basket $basket): ProjectBasketServiceContract
    {
        return new ProjectBasketService($this->project, $basket, $this->repository);
    }

    // ---

    public function createOrderByBasket(Basket $basket, CreateProjectOrderByBasketData $data): Order
    {
        return (new CreateProjectOrderByBasketAction($this->project, $basket, $data))->handle();
    }

    public function getOrder(GetProjectOrderData $data): Order
    {
        if ($data->orderId !== null) {
            return $this->repository->order()->findById($this->project, $data->orderId);
        }

        throw new ProjectOrderNotFound();
    }

    public function order(Order $order): ProjectOrderServiceContract
    {
        return new ProjectOrderService($this->project, $order, $this->repository);
    }

    // ---
}
