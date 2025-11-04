<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware\View;

use Project\Default\Module\Entities\Project;
use Spatie\Multitenancy\Models\Tenant;

abstract class AbstractShare
{
    protected Project $project;

    public function __construct()
    {
        /** @var Project $project */
        $project = Tenant::current();

        $this->project = $project;
    }
}
