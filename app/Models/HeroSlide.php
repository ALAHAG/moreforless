<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    protected $fillable = [
        'image_path',
        'image_mobile_path',
        'alt',
        'headline',
        'subheadline',
        'cta_label',
        'cta_url',
        'cta2_label',
        'cta2_url',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return Storage::disk(config('site.media_disk'))->url($this->image_path);
    }

    public function mobileImageUrl(): ?string
    {
        return $this->image_mobile_path
            ? Storage::disk(config('site.media_disk'))->url($this->image_mobile_path)
            : null;
    }

    public function hasMobileImage(): bool
    {
        return filled($this->image_mobile_path);
    }
}
