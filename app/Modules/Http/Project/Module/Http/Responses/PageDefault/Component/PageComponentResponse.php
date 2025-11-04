<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component;

use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Http\Project\Module\Actions\HandlePageDefaultComponent;
use Http\Project\Module\Http\Responses\AbstractResponse;

final class PageComponentResponse extends AbstractResponse
{
    public function __construct(
        public readonly ComponentTypeEnum $type,

        public readonly ?string $title = null,
        public readonly ?string $annotation = null,

        public readonly PageComponentStatusEnum $status = PageComponentStatusEnum::NEW,

        public readonly ?AbstractResponse $content = null,
    ) {}

    public static function fromEntity(PageComponent $pageComponent): self
    {
        return self::from([
            'type' => $pageComponent->type,

            'title' => $pageComponent->title,
            'annotation' => $pageComponent->annotation,

            'status' => $pageComponent->status,

            'static' => $pageComponent->static,
            'is_mirror' => $pageComponent->is_mirror,

            'content' => (new HandlePageDefaultComponent($pageComponent))->handle(),
        ]);
    }
}
