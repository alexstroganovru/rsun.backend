<?php

declare(strict_types=1);

namespace Admin\Default\Module\Entities;

use Admin\Default\Module\Dictionaries\AdminUserDictionary;
use App\Models\Traits\HasAlias;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Permissions\Traits\HasMoonShinePermissions;

/**
 * @mixin IdeHelperAdminUser
 */
class AdminUser extends MoonshineUser
{
    use HasAlias;
    use HasMoonShinePermissions;

    public const string MORPH_ALIAS = AdminUserDictionary::MORPH_ALIAS;

    protected $table = AdminUserDictionary::TABLE;
}
