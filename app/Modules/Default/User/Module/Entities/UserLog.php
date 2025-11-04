<?php

declare(strict_types=1);

namespace Default\User\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Enums\UserLogTypeEnum;

/**
 * @mixin IdeHelperUserLog
 */
class UserLog extends AbstractLogModel
{
    protected $table = UserDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => UserLogTypeEnum::class];
    }
}
