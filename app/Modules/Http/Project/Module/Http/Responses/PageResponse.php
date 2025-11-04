<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses;

use Http\Project\Module\Http\Responses\PageDefault\PageDefaultResponse;
use Http\Project\Module\Http\Responses\PageProduct\PageProductResponse;

final class PageResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $template,
        public readonly PageDefaultResponse|PageProductResponse $content,
    ) {}
}
