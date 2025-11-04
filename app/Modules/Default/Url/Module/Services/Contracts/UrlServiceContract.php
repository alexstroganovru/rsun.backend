<?php

declare(strict_types=1);

namespace Default\Url\Module\Services\Contracts;

use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Url;

interface UrlServiceContract
{
    public function generateSlug(int|string $slug = 4): string;

    public function create(HasUrl $model, CreateUrlData $data): Url;

    public function update(HasUrl $model, UpdateUrlData $data): void;
}
