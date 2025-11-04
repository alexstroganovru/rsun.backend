<?php

declare(strict_types=1);

namespace Default\Page\Module\Services\Contracts;

use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;

interface PageServiceContract
{
    public function get(): Page;

    public function set(Page $page): self;

    public function refresh(): self;

    public function update(UpdatePageData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusPageData $data, bool $refresh = false): self;

    // ---

    public function addComponent(CreatePageComponentData $data): PageComponent;

    public function component(PageComponent $pageComponent): PageComponentServiceContract;
}
