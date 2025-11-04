<?php

declare(strict_types=1);

use App\Enums\CurrencyEnum;

if (! function_exists('isActive')) {
    function isActive(string $path, string $class = 'isActive'): string
    {
        str_starts_with($path, '/') && $path = mb_substr($path, 1);

        return Request::is($path) ? $class : '';
    }
}

if (! function_exists('isActiveAndChildren')) {
    function isActiveAndChildren(string $path, string $class = 'isActive'): string
    {
        str_starts_with($path, '/') && $path = mb_substr($path, 1);

        return Request::is($path) || Request::is($path.'/*') ? $class : '';
    }
}

if (! function_exists('printCurrency')) {
    function printCurrency(CurrencyEnum $currency): string
    {
        return match ($currency) {
            CurrencyEnum::RUB => ' <i class="icon icon-ruble">руб</i>',
            CurrencyEnum::USD => ' <i class="icon icon-usd">$</i>',
            default => throw new RuntimeException('Unexpected match value'),
        };
    }
}

if (! function_exists('printPrice')) {
    function printPrice(
        float $price,
        ?CurrencyEnum $currency = null,
        ?string $type = null
    ): string {
        $printPrice = (string) $price;

        $currency !== null && $printPrice .= printCurrency($currency);

        $type !== null && $printPrice .= '<small>'.$type.'</small>';

        return $printPrice;
    }
}
