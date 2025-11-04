<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware\View;

use Closure;
use Http\Project\Module\Exceptions\MenuNotFound;
use Illuminate\Http\Request;
use View;

class ShareTemplateDir extends AbstractShare
{
    public string $variableName = 'templateDir';

    public function handle(Request $request, Closure $next): mixed
    {
        try {
            View::share(
                $this->variableName,
                sprintf('/template/%s', $this->project->template->getSlug())
            );

            return $next($request);
        } catch (MenuNotFound) {
            return $next($request);
        }
    }
}
