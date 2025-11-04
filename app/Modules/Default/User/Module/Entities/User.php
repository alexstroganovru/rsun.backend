<?php

declare(strict_types=1);

namespace Default\User\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\HasAlias;
use App\Models\Traits\UseUuid;
use Default\User\Database\Factories\UserFactory;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Enums\UserStatusEnum;
use Default\User\Module\Events\UserCreated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Media\Default\Module\Entities\Contracts\HasMedia;

/**
 * @mixin IdeHelperUser
 */
class User extends Authenticatable implements HasLog, HasMedia, HasStatus
{
    use HasAlias;
    use HasApiTokens;
    use HasFactory;
    use Traits\Media;
    use Traits\Names;
    use UseUuid;

    public const string MORPH_ALIAS = UserDictionary::MORPH_ALIAS;

    protected $fillable = [
        UserDictionary::FIELD_FIRSTNAME,
        UserDictionary::FIELD_MIDDLENAME,
        UserDictionary::FIELD_LASTNAME,

        UserDictionary::FIELD_PHONE,
        UserDictionary::FIELD_EMAIL,
    ];

    protected $hidden = [UserDictionary::FIELD_ID, ModelDictionary::FIELD_PIVOT];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => UserCreated::class];

    public function statusList(): HasMany
    {
        return $this->hasMany(UserStatus::class, UserDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(UserLog::class, UserDictionary::FIELD_RELATION_ID);
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    protected function casts(): array
    {
        return [
            UserDictionary::FIELD_STATUS => UserStatusEnum::class,

            ModelDictionary::FIELD_CREATED_AT => ModelDictionary::DATE_FORMAT,
            ModelDictionary::FIELD_UPDATED_AT => ModelDictionary::DATE_FORMAT,
        ];
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
