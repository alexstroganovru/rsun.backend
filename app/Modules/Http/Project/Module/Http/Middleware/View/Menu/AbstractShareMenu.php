<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware\View\Menu;

use Closure;
use Http\Project\Module\Exceptions\MenuNotFound;
use Http\Project\Module\Http\Middleware\View\AbstractShare;
use Http\Project\Module\Services\ProjectHttpManager;
use Illuminate\Http\Request;
use View;

abstract class AbstractShareMenu extends AbstractShare
{
    public function handle(Request $request, Closure $next): mixed
    {
        try {
            View::share(
                $this->variableName,
                ProjectHttpManager::service($this->project)
                    ->getMenu($this->slug)
            );

            return $next($request);
        } catch (MenuNotFound) {
            return $next($request);
        }
    }
}
