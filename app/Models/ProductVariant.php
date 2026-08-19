<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'size',
        'colour',
        'retail_price',
        'compare_at_price',
        'wholesale_price',
        'is_available',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'retail_price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'wholesale_price' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('size')->orderBy('colour');
    }

    /** Variant price, falling back to the product's when not overridden. */
    public function retailPrice(): ?float
    {
        $price = $this->retail_price ?? $this->product?->price;

        return $price === null ? null : (float) $price;
    }

    public function compareAtPrice(): ?float
    {
        $price = $this->compare_at_price ?? $this->product?->compare_at_price;

        return $price === null ? null : (float) $price;
    }

    /** "M / Navy", or whichever half exists. */
    public function label(): string
    {
        return collect([$this->size, $this->colour])->filter()->implode(' / ') ?: 'One size';
    }
}
