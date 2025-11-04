<?php

declare(strict_types=1);

namespace Default\Company\Module\Actions;

use Default\Company\Module\Data\Company\CreateCompanyData;
use Default\Company\Module\Entities\Company;

final class CreateCompanyAction extends AbstractAction
{
    public function __construct(public CreateCompanyData $data)
    {
        parent::__construct();
    }

    public function handle(): Company
    {
        return $this->repository->create($this->data);
    }
}
