<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS = [
        'nuevo' => ['label' => 'Nuevo', 'cls' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300'],
        'confirmado' => ['label' => 'Confirmado', 'cls' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300'],
        'enviado' => ['label' => 'Enviado', 'cls' => 'bg-violet-100 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300'],
        'entregado' => ['label' => 'Entregado', 'cls' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'],
        'cancelado' => ['label' => 'Cancelado', 'cls' => 'bg-stone-200 text-stone-600 dark:bg-stone-700 dark:text-stone-300'],
    ];

    protected $fillable = [
        'code', 'items', 'total', 'customer_name', 'customer_phone', 'customer_city', 'customer_notes',
        'status', 'stock_applied', 'coupons', 'created_at',
    ];

    protected $casts = ['items' => 'array', 'total' => 'float', 'stock_applied' => 'boolean', 'coupons' => 'integer'];

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            $o->code ??= strtoupper(Str::random(8));
        });
    }
}
