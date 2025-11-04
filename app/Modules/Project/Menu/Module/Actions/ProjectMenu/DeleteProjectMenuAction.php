<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenu;

final class DeleteProjectMenuAction extends AbstractProjectMenuAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->project, $this->projectMenu);
    }
}
