<?php

declare(strict_types=1);

namespace Default\Seo\Module\Repositories\Contracts;

use Default\Seo\Module\Data\SeoData;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Seo;

interface SeoRepositoryContract
{
    public function existsByEntity(HasSeo $model): bool;

    public function findByEntity(HasSeo $model): Seo;

    public function create(HasSeo $model, SeoData $data): Seo;

    public function update(HasSeo $model, SeoData $data): void;
}
