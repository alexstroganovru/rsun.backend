<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Menu;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Project\Menu\Module\Entities\ProjectMenu;
use Spatie\LaravelData\DataCollection;

/**
 * @property-read DataCollection<MenuElementResponse> $elements
 */
final class MenuResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $title,
        public readonly DataCollection $elements,
    ) {}

    public static function fromEntity(ProjectMenu $menu): self
    {
        return new self(
            $menu->title,
            MenuElementResponse::collect($menu->elementList->toTree(), DataCollection::class),
        );
    }
}
