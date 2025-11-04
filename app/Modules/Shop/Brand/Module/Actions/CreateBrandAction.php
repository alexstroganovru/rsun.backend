<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Actions;

use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Entities\Brand;

final class CreateBrandAction extends AbstractAction
{
    public function __construct(public CreateBrandData $data)
    {
        parent::__construct();
    }

    public function handle(): Brand
    {
        return $this->repository->create($this->data);
    }
}
