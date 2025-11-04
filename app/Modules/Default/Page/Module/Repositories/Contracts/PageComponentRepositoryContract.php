<?php

declare(strict_types=1);

namespace Default\Page\Module\Repositories\Contracts;

use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;

interface PageComponentRepositoryContract
{
    public function existsById(Page $page, string $pageComponentId): bool;

    public function findById(Page $page, string $pageComponentId): PageComponent;

    public function load(Page $page, PageComponent $pageComponent, string|array $relationship = []): PageComponent;

    public function fresh(Page $page, PageComponent $pageComponent): PageComponent;

    public function create(Page $page, CreatePageComponentData $data): PageComponent;

    public function update(
        Page $page,
        PageComponent $pageComponent,
        UpdatePageComponentData $data
    ): void;

    public function delete(Page $page, PageComponent $pageComponent): void;

    public function changeStatus(
        Page $page,
        PageComponent $pageComponent,
        ChangeStatusPageComponentData $data
    ): void;
}
