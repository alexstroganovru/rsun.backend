<?php

declare(strict_types=1);

namespace Default\Page\Module\Repositories\Contracts;

use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Entities\Page;

interface PageRepositoryContract
{
    public function component(): PageComponentRepositoryContract;

    // ---

    public function existsById(string $pageId): bool;

    public function existsByPath(string $path): bool;

    public function findById(string $pageId): Page;

    public function findByPath(string $path): Page;

    public function load(Page $page, string|array $relationship = []): Page;

    public function fresh(Page $page): Page;

    public function create(CreatePageData $data): Page;

    public function update(Page $page, UpdatePageData $data): void;

    public function delete(Page $page): void;

    public function changeStatus(Page $page, ChangeStatusPageData $data): void;
}
