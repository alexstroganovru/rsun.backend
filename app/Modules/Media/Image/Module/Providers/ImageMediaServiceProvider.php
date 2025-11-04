<?php

declare(strict_types=1);

namespace Media\Image\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Media\Image\Module\Entities\ImageMedia;

class ImageMediaServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'MediaImage';

    protected string $nameLower = ImageMedia::MORPH_ALIAS;

    protected array $morphMap = [ImageMedia::class];

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
