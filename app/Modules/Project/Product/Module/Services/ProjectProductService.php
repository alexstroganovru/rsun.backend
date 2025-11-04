<?php

declare(strict_types=1);

namespace Project\Product\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Product\Module\Actions\ChangeStatusProjectProductAction;
use Project\Product\Module\Actions\DeleteProjectProductAction;
use Project\Product\Module\Actions\UpdateProjectProductAction;
use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotFoundInProject;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;
use Project\Product\Module\Services\Contracts\ProjectProductServiceContract;

final class ProjectProductService extends AbstractService implements ProjectProductServiceContract
{
    private ProjectProduct $projectProduct;

    public function __construct(
        private readonly Project $project,
        ProjectProduct $projectProduct,
        private readonly ProjectProductRepositoryContract $repository,
    ) {
        $this->set($projectProduct);
    }

    public function get(): ProjectProduct
    {
        return $this->projectProduct;
    }

    public function set(ProjectProduct $projectProduct): self
    {
        $projectProduct->getProjectId() !== $this->project->getKey() && throw new ProjectProductNotFoundInProject();

        $this->projectProduct = $this->repository->load($this->project, $projectProduct);

        return $this;
    }

    public function refresh(): self
    {
        $this->projectProduct = $this->repository->fresh($this->project, $this->projectProduct);

        return $this;
    }

    public function update(UpdateProjectProductData $data, bool $refresh = false): self
    {
        (new UpdateProjectProductAction($this->project, $this->projectProduct, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteProjectProductAction($this->project, $this->projectProduct))->handle();
    }

    public function changeStatus(ChangeStatusProjectProductData $data, bool $refresh = false): self
    {
        (new ChangeStatusProjectProductAction($this->project, $this->projectProduct, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
