<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];
    protected $casts = ['value' => 'array'];

    /** Valores por defecto: se combinan con lo guardado. */
    public const DEFAULTS = [
        'store' => [
            'name' => 'Mi Tienda',
            'tagline' => 'Catálogo exclusivo',
            'logoUrl' => '',
            'brandColor' => '#9f1d1d',
            'whatsapp' => '',
            'instagram' => '',
            'facebook' => '',
            'tiktok' => '',
            'heroBadge' => '',
            'heroTag' => '',
            'heroTitle' => "El arte\nde destacar",
            'heroSubtitle' => '',
            'heroImage' => '',
            'currency' => 'USD',
            'pageSize' => 24,
            'snow' => false,
            'footerText' => '',
        ],
        'raffle' => [
            'active' => false,
            'title' => '',
            'prize' => '',
            'endDate' => '',
            'ticketAmount' => 20,
            'participants' => 0,
            'terms' => '',
            'collageUrl' => '',
        ],
    ];

    protected static array $memo = [];

    public static function get(string $key): array
    {
        return static::$memo[$key] ??= array_merge(
            static::DEFAULTS[$key] ?? [],
            static::find($key)?->value ?? [],
        );
    }

    public static function put(string $key, array $data): void
    {
        $merged = array_merge(static::get($key), $data);
        static::updateOrCreate(['key' => $key], ['value' => $merged]);
        static::$memo[$key] = $merged;
    }

    public static function forget(): void
    {
        static::$memo = [];
    }
}
