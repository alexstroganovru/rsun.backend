<?php

declare(strict_types=1);

namespace Media\Image\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Media\Image\Module\Services\Contracts\ImageMediaServiceContract;
use Media\Image\Module\Services\ImageMediaService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function services(): void
    {
        $this->app->bind(ImageMediaServiceContract::class, ImageMediaService::class);
    }

    protected function repositories(): void {}
}
