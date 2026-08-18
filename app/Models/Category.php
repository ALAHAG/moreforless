<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'eyebrow',
        'heading',
        'intro',
        'card_description',
        'image_path',
        'image_alt',
        'highlight_cards',
        'reverse',
        'muted',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlight_cards' => 'array',
            'reverse' => 'boolean',
            'muted' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function publishedProducts(): HasMany
    {
        return $this->products()->where('is_published', true)->orderBy('sort_order')->orderBy('name');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk(config('site.media_disk'))->url($this->image_path) : null;
    }
}
