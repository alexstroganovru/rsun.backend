<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;

if (! function_exists('getMorphData')) {
    function getMorphData(Model $model, ?string $name = null): array
    {
        return [
            ($name !== null ? $name.'_' : '').'type' => $model->getMorphClass(),
            ($name !== null ? $name.'_' : '').'id' => $model->getKey(),
        ];
    }
}
