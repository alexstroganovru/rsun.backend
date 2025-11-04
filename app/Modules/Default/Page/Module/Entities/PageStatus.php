<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities;

use App\Models\AbstractStatusModel;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Enums\PageStatusEnum;

/**
 * @mixin IdeHelperPageStatus
 */
class PageStatus extends AbstractStatusModel
{
    protected $table = PageDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [PageDictionary::FIELD_STATUS => PageStatusEnum::class];
    }
}
