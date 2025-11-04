<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Enums\PageLogTypeEnum;

/**
 * @mixin IdeHelperPageLog
 */
class PageLog extends AbstractLogModel
{
    protected $table = PageDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => PageLogTypeEnum::class];
    }
}
