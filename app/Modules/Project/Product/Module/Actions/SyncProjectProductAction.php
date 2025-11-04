<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

use DB;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Entities\ProjectProduct;

final class SyncProjectProductAction extends AbstractProjectProductAction
{
    public function __construct(
        public Project $project,
        public ProjectProduct $projectProduct,
    ) {
        parent::__construct($project, $projectProduct);
    }

    public function handle(): void
    {
        $this->validate();

        DB::transaction(function (): void {
            // TODO: добавить вызов метода для синхронизации данных
        });
    }
}
