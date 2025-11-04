<?php

declare(strict_types=1);

namespace Default\Component\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Category\ComponentCategory;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Entities\Multi\ComponentMulti;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Subpage\ComponentSubpage;
use Default\Component\Module\Entities\Text\ComponentText;

class ComponentServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Component';

    protected string $nameLower = Component::MORPH_ALIAS;

    protected array $morphMap = [
        Component::class,
        ComponentGroup::class,

        // ---

        ComponentMulti::class,

        ComponentSubpage::class,
        ComponentText::class,
        ComponentBanner::class,

        ComponentCategory::class,
        ComponentSlider::class,
    ];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
