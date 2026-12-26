<?php

namespace App\Support;

class Money
{
    public static function format(float|int|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $amount = (float) $value;

        if (abs($amount) > 0 && abs($amount) < 0.01) {
            return '< $ 0.01';
        }

        return '$ '.number_format($amount, 2);
    }
}
