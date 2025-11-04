<?php

declare(strict_types=1);

namespace Default\Seo\Module\Services\Contracts;

use Default\Seo\Module\Data\SeoData;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Seo;

interface SeoServiceContract
{
    public function create(HasSeo $model, SeoData $data): Seo;

    public function update(HasSeo $model, SeoData $data): void;
}
