<?php

declare(strict_types=1);

namespace App\Support\Macros;

use Illuminate\Support\Collection;

class CollectionMacros
{
    public static function register(): void
    {
        Collection::macro('insertBeforeLast', function ($key, $value) {
            /** @var Collection $this */
            $lastKey = $this->keys()->last();
            $lastValue = $this->pull($lastKey);

            $this->put($key, $value);
            $this->put($lastKey, $lastValue);

            return $this;
        });
    }
}
