<?php

declare(strict_types=1);

namespace Default\Component\Module\Events;

use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class ComponentGroupCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(ComponentGroup $componentGroup)
    {
        $componentGroup->statusList()->create([ComponentGroupDictionary::FIELD_STATUS => ComponentGroupStatusEnum::default()]);
    }
}
