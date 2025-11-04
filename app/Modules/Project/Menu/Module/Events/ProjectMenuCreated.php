<?php

declare(strict_types=1);

namespace Project\Menu\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;

final class ProjectMenuCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(ProjectMenu $projectMenu)
    {
        $projectMenu->statusList()->create([ProjectMenuDictionary::FIELD_STATUS => ProjectMenuStatusEnum::default()]);
    }
}
