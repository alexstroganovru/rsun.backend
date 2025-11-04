<?php

declare(strict_types=1);

namespace Default\Component\Module\Events;

use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentStatusEnum;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class ComponentCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Component $component)
    {
        $component->statusList()->create([ComponentDictionary::FIELD_STATUS => ComponentStatusEnum::default()]);
    }
}
