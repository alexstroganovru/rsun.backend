<?php

declare(strict_types=1);

namespace Default\Seo\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Seo\Module\Enums\SeoLogTypeEnum;

/**
 * @mixin IdeHelperSeoLog
 */
class SeoLog extends AbstractLogModel
{
    protected $table = SeoDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => SeoLogTypeEnum::class];
    }
}
