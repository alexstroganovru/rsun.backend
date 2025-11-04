<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Middleware\View;

use Closure;
use Http\Project\Module\Exceptions\MenuNotFound;
use Http\Project\Module\Services\ProjectHttpManager;
use Illuminate\Http\Request;
use Project\Default\Module\Data\Basket\GetProjectBasketData;
use View;

class ShareBasket extends AbstractShare
{
    public string $variableName = 'basket';

    public function handle(Request $request, Closure $next): mixed
    {
        try {
            View::share(
                $this->variableName,
                ProjectHttpManager::service($this->project)
                    ->basket(GetProjectBasketData::from([
                        'userId' => auth()?->id(),
                        'sessionId' => session()?->getId(),
                    ]))
                    ->getData()
            );

            return $next($request);
        } catch (MenuNotFound) {
            return $next($request);
        }
    }
}
