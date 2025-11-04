<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct;

use App\View\Components\Breadcrumbs\BreadcrumbData;
use App\View\Components\SeoMeta\SeoMetaData;
use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\ProductListResponse;
use Http\Project\Module\Http\Responses\PageProduct\Product\ProductResponse;

final class PageProductResponse extends AbstractResponse
{
    public function __construct(
        public ProductResponse $product,

        public readonly ?ProductListResponse $siblingList = null,

        public readonly ?BreadcrumbData $breadcrumb = null,
        public readonly ?SeoMetaData $seo = null,
    ) {}
}
