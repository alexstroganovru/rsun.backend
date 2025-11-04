<?php

declare(strict_types=1);

namespace Default\Url\Module\Entities\Contracts;

use Default\Url\Module\Entities\Url;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * @property Url $url
 * @property-read string $endpoint
 */
interface HasUrl
{
    public function url(): MorphOne;

    public function getUrlCache(): bool;

    public function clearUrlCache(): bool;
}
