<?php

declare(strict_types=1);

namespace Default\Seo\Module\Entities\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphOne;

interface HasSeo
{
    public function seo(): MorphOne;

    public function getSeoCache(): bool;

    public function clearSeoCache(): bool;
}
