<?php

declare(strict_types=1);

namespace Http\Project\Module\Services;

use Default\Page\Module\Entities\Page;
use Http\Project\Module\Actions\HandlePageDefault;
use Http\Project\Module\Actions\HandlePageProduct;
use Http\Project\Module\Exceptions\PageTypeNotImplement;
use Http\Project\Module\Http\Responses\Menu\MenuResponse;
use Http\Project\Module\Http\Responses\PageResponse;
use Http\Project\Module\Repositories\Contracts\ProjectHttpRepositoryContract;
use Http\Project\Module\Services\Contracts\ProjectBasketHttpServiceContract;
use Http\Project\Module\Services\Contracts\ProjectHttpServiceContract;
use Http\Project\Module\Services\Contracts\ProjectOrderHttpServiceContract;
use Illuminate\Support\Facades\View;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Data\Order\GetProjectOrderData;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectTemplateEnum;
use Project\Default\Module\Services\Contracts\ProjectServiceContract;
use Project\Default\Module\Services\ProjectManager;
use Project\Menu\Module\Data\ProjectMenu\GetProjectMenuData;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Basket\Module\Entities\Basket;

class ProjectHttpService extends AbstractService implements ProjectHttpServiceContract
{
    public const MODULE_NAME = 'http_project';

    private const TEMPLATE_PATTERN = self::MODULE_NAME.'::%s.%s';

    private ProjectServiceContract $service;

    public function __construct(
        private readonly Project $project,
        private readonly ProjectHttpRepositoryContract $repository
    ) {
        $this->service = ProjectManager::service($project);
    }

    public function getMenu(string $slug): MenuResponse
    {
        return MenuResponse::fromEntity($this->service->getMenu(GetProjectMenuData::from(['slug' => $slug])));
    }

    // ---

    public function getIndexPage(): PageResponse
    {
        return $this->handlePage($this->repository->getIndexPage($this->project));
    }

    public function getErrorPage(): PageResponse
    {
        return $this->handlePage($this->repository->getErrorPage($this->project), template: '404');
    }

    public function getPage(string $endpoint): PageResponse
    {
        $page = $this->repository->getPage($this->project, $endpoint);

        if ($page instanceof Page) {
            return $this->handlePage($page);
        }

        if ($page instanceof ProjectProduct) {
            return $this->handleProduct($page);
        }

        throw new PageTypeNotImplement();
    }

    // ---

    public function basket(GetProjectBasketData $data): ProjectBasketHttpServiceContract
    {
        $basket = $this->service->getBasket($data);

        return new ProjectBasketHttpService($this->project, $this->service->basket($basket));
    }

    // ---

    public function createOrderByBasket(Basket $basket, CreateProjectOrderByBasketData $data): ProjectOrderHttpServiceContract
    {
        $order = $this->service->createOrderByBasket($basket, $data);

        return new ProjectOrderHttpService($this->project, $this->service->order($order));
    }

    public function order(GetProjectOrderData $data): ProjectOrderHttpServiceContract
    {
        $order = $this->service->getOrder($data);

        return new ProjectOrderHttpService($this->project, $this->service->order($order));
    }

    // ---

    public function generateTemplateName(string $template): string
    {
        $templateProject = sprintf(self::TEMPLATE_PATTERN, $this->project->template->getSlug(), $template);

        return View::exists($templateProject) ? $templateProject :
            sprintf(self::TEMPLATE_PATTERN, ProjectTemplateEnum::DEFAULT->getSlug(), $template);
    }

    // ---

    private function handlePage(Page $page, string $template = 'page'): PageResponse
    {
        return PageResponse::from([
            'template' => $this->generateTemplateName($template),
            'content' => (new HandlePageDefault($page))->handle(),
        ]);
    }

    private function handleProduct(ProjectProduct $projectProduct, string $template = 'product'): PageResponse
    {
        return PageResponse::from([
            'template' => $this->generateTemplateName($template),
            'content' => (new HandlePageProduct($projectProduct))->handle(),
        ]);
    }
}
