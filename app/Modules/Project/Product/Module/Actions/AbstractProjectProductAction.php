<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

use Project\Default\Module\Entities\Project;
use Project\Product\Module\Entities\ProjectProduct;

abstract class AbstractProjectProductAction extends AbstractAction
{
    public function __construct(
        public Project $project,
        public ProjectProduct $projectProduct,
    ) {
        parent::__construct($project);
    }

    public function validate(): void {}
}
