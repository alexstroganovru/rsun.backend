<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Enums\PageComponentLogTypeEnum;

/**
 * @mixin IdeHelperPageComponentLog
 */
class PageComponentLog extends AbstractLogModel
{
    protected $table = PageComponentDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => PageComponentLogTypeEnum::class];
    }
}
