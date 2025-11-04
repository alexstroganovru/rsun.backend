<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities;

use App\Models\AbstractStatusModel;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Enums\PageComponentStatusEnum;

/**
 * @mixin IdeHelperPageComponentStatus
 */
class PageComponentStatus extends AbstractStatusModel
{
    protected $table = PageComponentDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [PageComponentDictionary::FIELD_STATUS => PageComponentStatusEnum::class];
    }
}
