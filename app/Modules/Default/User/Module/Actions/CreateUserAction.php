<?php

declare(strict_types=1);

namespace Default\User\Module\Actions;

use Default\User\Module\Data\User\CreateUserData;
use Default\User\Module\Entities\User;

final class CreateUserAction extends AbstractAction
{
    public function __construct(public CreateUserData $data)
    {
        parent::__construct();
    }

    public function handle(): User
    {
        return $this->repository->create($this->data);
    }
}
