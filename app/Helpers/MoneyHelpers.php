<?php

declare(strict_types=1);

if (! function_exists('formatedAmount')) {
    function formatedAmount(?int $amount): ?string
    {
        if ($amount === null) {
            return null;
        }

        $formatedAmount = number_format($amount / 100, 2, '.', ' ');

        str_ends_with($formatedAmount, '0') && $formatedAmount = mb_substr($formatedAmount, 0, -1);
        str_ends_with($formatedAmount, '.0') && $formatedAmount = mb_substr($formatedAmount, 0, -2);

        return $formatedAmount;
    }
}

if (! function_exists('floatAmount')) {
    function floatAmount(?int $amount): ?float
    {
        if ($amount === null) {
            return null;
        }

        return $amount / 100;
    }
}
