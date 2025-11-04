<?php

declare(strict_types=1);

namespace Project\Default\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;

final class ProjectCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Project $project)
    {
        $project->statusList()->create([ProjectDictionary::FIELD_STATUS => ProjectStatusEnum::default()]);
    }
}
