<?php

use App\Models\Setting;

if (! function_exists('store')) {
    function store(?string $key = null, $default = null)
    {
        $s = Setting::get('store');

        return $key ? ($s[$key] ?? $default) : $s;
    }
}

if (! function_exists('money')) {
    function money($n, ?string $currency = null): string
    {
        $currency ??= store('currency', 'USD');
        $symbols = ['USD' => '$', 'EUR' => '€', 'COP' => '$', 'PEN' => 'S/', 'MXN' => '$', 'CLP' => '$'];
        $decimals = in_array($currency, ['COP', 'CLP']) ? 0 : 2;

        return ($symbols[$currency] ?? $currency.' ').number_format((float) $n, $decimals, ',', '.');
    }
}

if (! function_exists('img_url')) {
    function img_url(?string $src): string
    {
        if (! $src) {
            return '';
        }

        return preg_match('#^(https?:|data:|/)#', $src) ? $src : asset($src);
    }
}

if (! function_exists('wa_number')) {
    function wa_number(?string $raw): string
    {
        $d = preg_replace('/\D/', '', (string) $raw);

        return str_starts_with($d, '0') ? '593'.substr($d, 1) : $d;
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $phone, string $text): string
    {
        return 'https://wa.me/'.wa_number($phone).'?text='.rawurlencode($text);
    }
}

if (! function_exists('ink_for')) {
    function ink_for(?string $hex): string
    {
        $h = ltrim((string) $hex, '#');
        [$r, $g, $b] = array_map(fn ($i) => hexdec(substr(str_pad($h, 6, '0'), $i, 2)), [0, 2, 4]);

        return ($r * 299 + $g * 587 + $b * 114) / 1000 > 150 ? '#111111' : '#ffffff';
    }
}

if (! function_exists('genders')) {
    function genders(): array
    {
        return ['hombre' => 'Hombre', 'mujer' => 'Mujer', 'unisex' => 'Unisex'];
    }
}
