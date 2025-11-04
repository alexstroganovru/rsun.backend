<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Page;

use DB;
use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Page\Module\Services\PageManager;
use Project\Default\Module\Actions\Project\AbstractProjectAction;
use Project\Default\Module\Entities\Project;

final class CreateProjectPageAction extends AbstractProjectAction
{
    public function __construct(
        public Project $project,
        public CreatePageData $data
    ) {
        parent::__construct($project);
    }

    public function handle(): Page
    {
        $this->validate();

        return DB::transaction(function (): Page {
            $page = PageManager::byNew($this->data)->get();

            $this->repository->page()->attachToProject($this->project, $page);

            return $page;
        });
    }

    public function validate(): void
    {
        parent::validate();

        $this->data->parent_id !== null && ! $this->repository->page()
            ->existsById($this->project, $this->data->parent_id) && throw new PageParentNotFound();
    }
}
