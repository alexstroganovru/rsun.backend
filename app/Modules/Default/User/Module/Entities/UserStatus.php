<?php

declare(strict_types=1);

namespace Default\User\Module\Entities;

use App\Models\AbstractStatusModel;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Enums\UserStatusEnum;

/**
 * @mixin IdeHelperUserStatus
 */
class UserStatus extends AbstractStatusModel
{
    protected $table = UserDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [UserDictionary::FIELD_STATUS => UserStatusEnum::class];
    }
}
