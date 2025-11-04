<?php

declare(strict_types=1);

namespace Default\User\Module\Actions;

use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Default\User\Module\Enums\UserStatusEnum;
use Default\User\Module\Exceptions\Entity\User\UserNotChangeStatus;

final class ChangeStatusUserAction extends AbstractUserAction
{
    public function __construct(
        public User $user,
        public ChangeStatusUserData $data
    ) {
        parent::__construct($user);
    }

    public function handle(): void
    {
        if ($this->user->{UserDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            UserStatusEnum::NEW => throw new UserNotChangeStatus('The user cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->user, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->user->{UserDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
