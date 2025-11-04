<?php

declare(strict_types=1);

namespace App\Models\Traits\Money;

use App\Dictionaries\ModelDictionary;

trait Price
{
    public function getPriceFieldName(): string
    {
        return ModelDictionary::FIELD_PRICE;
    }

    public function initializePrice(): void {}

    public function getPriceFloatAttribute(): ?float
    {
        return floatAmount($this->getAttribute($this->getPriceFieldName()));
    }

    public function getPriceFormatedAttribute(): ?string
    {
        return formatedAmount($this->getAttribute($this->getPriceFieldName()));
    }
}
