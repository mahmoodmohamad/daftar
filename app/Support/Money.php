<?php

namespace App\Support;

class Money
{
    /** Currencies Daftar can record, with the label shown in the UI. */
    public const CURRENCIES = [
        'EGP' => 'جنيه مصري',
        'USD' => 'دولار',
        'SAR' => 'ريال سعودي',
        'AED' => 'درهم إماراتي',
        'EUR' => 'يورو',
    ];

    public const DEFAULT = 'EGP';

    public static function keys(): string
    {
        return implode(',', array_keys(self::CURRENCIES));
    }

    /** 1,234.50 EGP => "1,234.50 ج.م" */
    public static function format(float|string|null $amount, string $currency = self::DEFAULT): string
    {
        $symbols = ['EGP' => 'ج.م', 'USD' => '$', 'SAR' => 'ر.س', 'AED' => 'د.إ', 'EUR' => '€'];

        return number_format((float) $amount, 2).' '.($symbols[$currency] ?? $currency);
    }
}
