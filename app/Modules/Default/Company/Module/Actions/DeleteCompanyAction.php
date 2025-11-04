<?php

declare(strict_types=1);

namespace Default\Company\Module\Actions;

final class DeleteCompanyAction extends AbstractCompanyAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->company);
    }
}
