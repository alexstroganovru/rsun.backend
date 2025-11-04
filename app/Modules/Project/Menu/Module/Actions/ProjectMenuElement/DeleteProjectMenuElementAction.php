<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenuElement;

final class DeleteProjectMenuElementAction extends AbstractProjectMenuElementAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->element()
            ->delete($this->project, $this->projectMenu, $this->projectMenuElement);

        $this->projectMenu->clearElementListCache();
    }
}
