<?php

declare(strict_types=1);

namespace Default\Page\Module\Services\Contracts;

use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use Default\Page\Module\Entities\PageComponent;

interface PageComponentServiceContract
{
    public function get(): PageComponent;

    public function set(PageComponent $pageComponent): self;

    public function refresh(): self;

    public function update(UpdatePageComponentData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusPageComponentData $data, bool $refresh = false): self;
}
