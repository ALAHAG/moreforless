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
        'show_in_menu',
        'show_on_home',
        'show_as_feature',
        'menu_colour',
        'menu_highlight',
    ];

    protected function casts(): array
    {
        return [
            'highlight_cards' => 'array',
            'reverse' => 'boolean',
            'muted' => 'boolean',
            'show_in_menu' => 'boolean',
            'show_on_home' => 'boolean',
            'show_as_feature' => 'boolean',
            'menu_highlight' => 'boolean',
        ];
    }

    /**
     * Inline style for the navigation link, or null to inherit the normal
     * styling. Kept as a style attribute rather than a Tailwind class because
     * the colour is arbitrary admin input — it cannot be known at build time,
     * and Tailwind only ships classes it can see in the source.
     */
    public function menuStyle(): ?string
    {
        $colour = $this->normalisedMenuColour();

        if ($colour === null) {
            return null;
        }

        return $this->menu_highlight
            ? "background-color: {$colour}; color: ".$this->readableTextColour($colour).';'
            : "color: {$colour};";
    }

    /**
     * Colour only, never a filled pill. The footer is a plain list, where a
     * badge reads as clutter — but the accent colour should still carry
     * through, which menuStyle() would not do when highlighting is on.
     */
    public function menuTextStyle(): ?string
    {
        $colour = $this->normalisedMenuColour();

        return $colour === null ? null : "color: {$colour};";
    }

    /** Only well-formed hex survives; anything else is ignored rather than injected. */
    private function normalisedMenuColour(): ?string
    {
        $colour = trim((string) $this->menu_colour);

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $colour) === 1
            ? $colour
            : null;
    }

    /**
     * Black or white text, whichever is readable on the given background.
     * Without this an admin could pick a pale yellow pill and render the label
     * invisible.
     */
    private function readableTextColour(string $hex): string
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        [$r, $g, $b] = [
            hexdec(substr($hex, 0, 2)) / 255,
            hexdec(substr($hex, 2, 2)) / 255,
            hexdec(substr($hex, 4, 2)) / 255,
        ];

        // Relative luminance, per WCAG.
        $channel = fn (float $c) => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        $luminance = 0.2126 * $channel($r) + 0.7152 * $channel($g) + 0.0722 * $channel($b);

        return $luminance > 0.45 ? '#1b1c1f' : '#ffffff';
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
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** Shown in the header and footer navigation. */
    public function scopeInMenu(Builder $query): Builder
    {
        return $query->where('show_in_menu', true);
    }

    /** Shown as a card in the home page's range grid. */
    public function scopeOnHome(Builder $query): Builder
    {
        return $query->where('show_on_home', true);
    }

    /**
     * Shown as a full-width alternating block on the home page. Separate from
     * onHome because these are large: a handful is a feature, a dozen is a wall.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('show_as_feature', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk(config('site.media_disk'))->url($this->image_path) : null;
    }

    /**
     * Optional copy falls back to the category name, so a category can be
     * created with nothing but a name and still render sensibly.
     */
    public function headingText(): string
    {
        return $this->heading ?: $this->name;
    }

    public function eyebrowText(): string
    {
        return $this->eyebrow ?: $this->name;
    }

    /** A category with products cannot be deleted without taking them with it. */
    public function isDeletable(): bool
    {
        return ! $this->products()->exists();
    }
}
