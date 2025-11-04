<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Menu;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Spatie\LaravelData\DataCollection;

final class MenuElementResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $title,
        public readonly string $endpoint,
        public readonly DataCollection $children,
    ) {}

    public static function fromEntity(ProjectMenuElement $projectMenuElement): self
    {
        return new self(
            $projectMenuElement->title,
            $projectMenuElement->endpoint,
            self::collect(
                $projectMenuElement->children
                    ->map(static fn (ProjectMenuElement $projectMenuElement) => MenuElementResponse::fromEntity($projectMenuElement)),
                DataCollection::class
            )
        );
    }
}
