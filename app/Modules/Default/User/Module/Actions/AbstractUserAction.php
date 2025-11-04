<?php

declare(strict_types=1);

namespace Default\User\Module\Actions;

use Default\User\Module\Entities\User;

abstract class AbstractUserAction extends AbstractAction
{
    public function __construct(
        public User $user,
    ) {
        parent::__construct();
    }

    public function validate(): void {}
}
