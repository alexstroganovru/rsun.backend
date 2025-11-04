<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware;

use Spatie\Multitenancy\Http\Middleware\NeedsTenant as BaseNeedsTenant;

final class NeedsTenant extends BaseNeedsTenant
{
    public function handleInvalidRequest(): void
    {
        abort(404, 'Site not found');
    }
}
