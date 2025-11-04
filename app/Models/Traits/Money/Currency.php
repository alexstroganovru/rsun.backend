<?php

declare(strict_types=1);

namespace App\Models\Traits\Money;

use App\Dictionaries\ModelDictionary;
use App\Enums\CurrencyEnum;

trait Currency
{
    public function getCurrencyFieldName(): string
    {
        return ModelDictionary::FIELD_CURRENCY;
    }

    public function initializeCurrency(): void
    {
        $this->fillable[] = $this->getCurrencyFieldName();
        $this->casts[$this->getCurrencyFieldName()] = CurrencyEnum::class;
    }
}
