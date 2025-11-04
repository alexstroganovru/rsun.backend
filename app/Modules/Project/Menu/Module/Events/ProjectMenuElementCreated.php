<?php

declare(strict_types=1);

namespace Project\Menu\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;

final class ProjectMenuElementCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(ProjectMenuElement $projectMenuElement)
    {
        $projectMenuElement->statusList()
            ->create([ProjectMenuElementDictionary::FIELD_STATUS => ProjectMenuElementStatusEnum::default()]);
    }
}
