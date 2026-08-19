<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'compare_at_price',
        'description',
        'image_path',
        'image_alt',
        'gallery',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'is_published' => 'boolean',
            'gallery' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /** @return Collection<int, ProductVariant> */
    public function availableVariants(): Collection
    {
        return $this->variants()->available()->ordered()->get();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk(config('site.media_disk'))->url($this->image_path) : null;
    }

    // ------------------------------------------------------------- gallery

    /**
     * Every gallery image, cover first.
     *
     * A null colour means the image applies to all colours; the front end
     * filters on that rather than the server re-rendering per selection.
     *
     * @return list<array{src: string, colour: ?string, alt: string}>
     */
    public function galleryImages(): array
    {
        $disk = Storage::disk(config('site.media_disk'));
        $images = [];

        if ($this->image_path) {
            $images[] = [
                'src' => $disk->url($this->image_path),
                'colour' => null,
                'alt' => $this->image_alt ?: $this->name,
            ];
        }

        // Defensive throughout: gallery is admin-authored JSON, and a
        // malformed value must degrade to the cover rather than 500 the page.
        foreach ($this->galleryGroups() as $group) {
            $colour = is_string($group['colour'] ?? null) && $group['colour'] !== ''
                ? $group['colour']
                : null;

            foreach ($group['images'] ?? [] as $path) {
                if (! is_string($path) || trim($path) === '') {
                    continue;
                }

                $images[] = [
                    'src' => $disk->url($path),
                    'colour' => $colour,
                    'alt' => $this->imageAlt($colour, count($images) + 1),
                ];
            }
        }

        return $images;
    }

    /** @return list<array{colour: ?string, images: list<string>}> */
    private function galleryGroups(): array
    {
        $gallery = $this->gallery;

        if (! is_array($gallery)) {
            return [];
        }

        return array_values(array_filter(
            $gallery,
            fn ($group) => is_array($group) && is_array($group['images'] ?? null)
        ));
    }

    /**
     * Derived rather than stored: these are repeated photographs of one
     * garment, so naming the product, colour and position is both honest and
     * more consistent than hand-typed alt text per image.
     */
    private function imageAlt(?string $colour, int $position): string
    {
        return $colour
            ? "{$this->name} in {$colour}, view {$position}"
            : "{$this->name}, view {$position}";
    }

    /** Colours that have at least one photo of their own. */
    public function galleryColours(): array
    {
        return collect($this->galleryGroups())
            ->pluck('colour')
            ->filter(fn ($colour) => is_string($colour) && $colour !== '')
            ->unique()
            ->values()
            ->all();
    }

    /** Every image URL, for the JSON-LD image array. */
    public function galleryUrls(): array
    {
        return array_values(array_unique(array_column($this->galleryImages(), 'src')));
    }

    /** Price formatted for display, or null when no price is set. */
    public function formattedPrice(): ?string
    {
        return $this->price === null ? null : self::money((float) $this->price);
    }

    public static function money(float $amount): string
    {
        return '$'.number_format($amount, 2);
    }

    // ------------------------------------------------------------- variants

    public function hasVariants(): bool
    {
        return $this->variants()->exists();
    }

    /**
     * Cheapest and dearest available variant price, for "from $X" labelling.
     *
     * @return array{0: float, 1: float}|null
     */
    public function priceRange(): ?array
    {
        $prices = $this->availableVariants()
            ->map(fn (ProductVariant $variant) => $variant->retailPrice())
            ->filter(fn (?float $price) => $price !== null);

        if ($prices->isEmpty()) {
            return $this->price === null ? null : [(float) $this->price, (float) $this->price];
        }

        return [(float) $prices->min(), (float) $prices->max()];
    }

    /** True when variants differ in price, so the card should say "from". */
    public function hasPriceRange(): bool
    {
        $range = $this->priceRange();

        return $range !== null && $range[0] < $range[1];
    }

    // ------------------------------------------------------------ discounts

    /**
     * A discount exists only when compare_at_price is genuinely higher than the
     * price. Anything else — equal, lower, or missing — is not a discount, and
     * showing one would be misleading.
     */
    public function hasDiscount(): bool
    {
        return $this->price !== null
            && $this->compare_at_price !== null
            && (float) $this->compare_at_price > (float) $this->price;
    }

    public function discountAmount(): ?float
    {
        return $this->hasDiscount()
            ? round((float) $this->compare_at_price - (float) $this->price, 2)
            : null;
    }

    public function discountPercent(): ?int
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        return (int) round(
            (((float) $this->compare_at_price - (float) $this->price) / (float) $this->compare_at_price) * 100
        );
    }

    /**
     * Badge text, in whichever format the admin has chosen under
     * Site content → Shop.
     */
    public function discountBadge(): ?string
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        return match (setting('shop.discount_badge_format', 'percent')) {
            'amount' => 'Save '.self::money($this->discountAmount()),
            'both' => '-'.$this->discountPercent().'%  ·  Save '.self::money($this->discountAmount()),
            default => '-'.$this->discountPercent().'%',
        };
    }
}
