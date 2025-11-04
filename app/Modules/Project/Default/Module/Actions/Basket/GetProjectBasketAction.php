<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Basket;

use Project\Default\Module\Actions\Project\AbstractProjectAction;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Exceptions\Entity\Basket\ProjectBasketNotFound;
use Shop\Basket\Module\Entities\Basket;

final class GetProjectBasketAction extends AbstractProjectAction
{
    public function __construct(
        public Project $project,
        public GetProjectBasketData $data,
    ) {
        parent::__construct($project);
    }

    public function handle(): Basket
    {
        if ($this->data->basketId !== null) {
            return $this->repository->basket()->findById($this->project, $this->data->basketId);
        }

        if ($this->data->userId !== null) {
            return $this->repository->basket()->firstByUserId($this->project, $this->data->userId);
        }

        if ($this->data->sessionId !== null) {
            return $this->repository->basket()->firstBySessionId($this->project, $this->data->sessionId);
        }

        throw new ProjectBasketNotFound();
    }
}
