<?php

declare(strict_types=1);

namespace Default\Company\Module\Actions;

use Default\Company\Module\Entities\Company;

abstract class AbstractCompanyAction extends AbstractAction
{
    public function __construct(
        public Company $company,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
