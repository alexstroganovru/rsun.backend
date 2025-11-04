<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities\Traits;

use Cache;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Banner\ComponentBanner;
use Default\Component\Module\Entities\Category\ComponentCategory;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Entities\Multi\ComponentMulti;
use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Subpage\ComponentSubpage;
use Default\Component\Module\Entities\Text\ComponentText;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentTypeNotImplemented;

trait PageComponentCaching
{
    public function generateDefaultCache(): self
    {
        return Cache::rememberForever(
            $this->getDefaultCacheKey(),
            fn () => $this->getRelationValue(PageComponentDictionary::RELATIONSHIP_DEFAULT)
        );
    }

    public function getDefaultCache(): bool
    {
        return Cache::get($this->getDefaultCacheKey());
    }

    public function clearDefaultCache(): bool
    {
        return Cache::forget($this->getDefaultCacheKey());
    }

    // ---

    public function generateComponentCache(): ?ComponentContract
    {
        return Cache::rememberForever(
            $this->getComponentCacheKey(),
            function (): ?ComponentContract {
                $componentId = ! $this->is_mirror ? $this->{ComponentDictionary::FIELD_RELATION_ID} :
                    $this->default->{ComponentDictionary::FIELD_RELATION_ID};

                return match ($this->type) {
                    ComponentTypeEnum::MULTI => ComponentMulti::query()->find($componentId),

                    ComponentTypeEnum::SUBPAGE => ComponentSubpage::query()->find($componentId),
                    ComponentTypeEnum::TEXT => ComponentText::query()->find($componentId),
                    ComponentTypeEnum::BANNER => ComponentBanner::query()->find($componentId),

                    ComponentTypeEnum::CATEGORY => ComponentCategory::query()->find($componentId),

                    ComponentTypeEnum::SLIDER => ComponentSlider::query()->find($componentId),

                    default => throw new PageComponentTypeNotImplemented(),
                };
            }
        );
    }

    public function getComponentCache(): bool
    {
        return Cache::get($this->getComponentCacheKey());
    }

    public function clearComponentCache(): bool
    {
        return Cache::forget($this->getComponentCacheKey());
    }

    // ---

    protected function getDefaultCacheKey(): string
    {
        return sprintf(PageComponentDictionary::CACHE_DEFAULT_PATTERN, $this->getMorphClass(), $this->getKey());
    }

    protected function getComponentCacheKey(): string
    {
        return sprintf(PageComponentDictionary::CACHE_COMPONENT_PATTERN, $this->getMorphClass(), $this->getKey());
    }
}
