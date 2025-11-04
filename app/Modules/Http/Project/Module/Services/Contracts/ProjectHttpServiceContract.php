<?php

declare(strict_types=1);

namespace Http\Project\Module\Services\Contracts;

use Http\Project\Module\Http\Responses\Menu\MenuResponse;
use Http\Project\Module\Http\Responses\PageResponse;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Data\Order\GetProjectOrderData;
use Shop\Basket\Module\Entities\Basket;

interface ProjectHttpServiceContract
{
    public function getMenu(string $slug): MenuResponse;

    // ---

    public function getIndexPage(): PageResponse;

    public function getErrorPage(): PageResponse;

    public function getPage(string $endpoint): PageResponse;

    // ---

    public function basket(GetProjectBasketData $data): ProjectBasketHttpServiceContract;

    // ---

    public function createOrderByBasket(Basket $basket, CreateProjectOrderByBasketData $data): ProjectOrderHttpServiceContract;

    public function order(GetProjectOrderData $data): ProjectOrderHttpServiceContract;

    // ---

    public function generateTemplateName(string $template): string;
}
