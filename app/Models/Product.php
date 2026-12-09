<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name', 'brand', 'category_id', 'model', 'gender', 'sku', 'price', 'discount', 'stock',
        'images', 'variants', 'size', 'notes', 'description', 'is_new', 'active', 'order',
    ];

    protected $casts = [
        'images' => 'array',
        'variants' => 'array',
        'price' => 'float',
        'discount' => 'integer',
        'stock' => 'integer',
        'order' => 'integer',
        'is_new' => 'boolean',
        'active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('active', true);
    }

    /** Se vende por presentaciones (decants 5ML / 10ML). */
    public function hasVariants(): bool
    {
        return ! empty($this->variants);
    }

    /** Precio final con el % de descuento aplicado. */
    public function finalPrice(): float
    {
        $d = (int) $this->discount;

        return $d > 0 ? round($this->price * (100 - $d) / 100, 2) : (float) $this->price;
    }

    /** Precio para ordenar: la variante más barata o el precio final. */
    public function sortPrice(): float
    {
        return $this->hasVariants()
            ? (float) min(array_map(fn ($v) => (float) $v['price'], $this->variants))
            : $this->finalPrice();
    }

    public function inStock(): bool
    {
        return $this->hasVariants() || $this->stock > 0;
    }

    public function cover(): ?string
    {
        return isset($this->images[0]) ? img_url($this->images[0]) : null;
    }
}
