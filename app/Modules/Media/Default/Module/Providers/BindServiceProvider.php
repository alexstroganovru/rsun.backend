<?php

declare(strict_types=1);

namespace Media\Default\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Media\Default\Module\Repositories\Contracts\MediaRepositoryContract;
use Media\Default\Module\Repositories\MediaRepository;
use Media\Default\Module\Services\Contracts\MediaServiceContract;
use Media\Default\Module\Services\MediaService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(MediaRepositoryContract::class, MediaRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(MediaServiceContract::class, MediaService::class);
    }
}
