<?php

declare(strict_types=1);

namespace Admin\Default\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;

class AdminUserDictionary extends AbstractDictionary
{
    public const string TABLE = 'moonshine_users';

    public const string MORPH_ALIAS = 'admin_user';
}
