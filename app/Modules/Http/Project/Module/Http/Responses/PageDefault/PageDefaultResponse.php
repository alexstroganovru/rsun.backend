<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault;

use App\View\Components\Breadcrumbs\BreadcrumbData;
use App\View\Components\SeoMeta\SeoMetaData;
use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
use Spatie\LaravelData\DataCollection;

/** @property-read DataCollection<PageComponentResponse> $componentList */
final class PageDefaultResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?PageComponentListResponse $componentList = null,

        public readonly ?BreadcrumbData $breadcrumb = null,
        public readonly ?SeoMetaData $seo = null,
    ) {}
}
