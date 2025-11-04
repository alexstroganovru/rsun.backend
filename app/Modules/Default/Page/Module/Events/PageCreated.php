<?php

declare(strict_types=1);

namespace Default\Page\Module\Events;

use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageStatusEnum;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class PageCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Page $page)
    {
        $page->statusList()->create([PageDictionary::FIELD_STATUS => PageStatusEnum::default()]);
    }
}
