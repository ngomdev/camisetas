<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

#[Fillable([
    'name', 'slug', 'description', 'short_description', 'cover_image', 'images', 
    'price', 'compare_at_price', 'sku', 'brand', 'team', 'championship', 'season', 
    'is_new', 'is_best_seller', 'is_featured', 'status', 'category_id', 
    'seo_title', 'seo_description', 'seo_keywords'
])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_new' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('is_new', true);
    }

    public function scopeBestSeller(Builder $query): Builder
    {
        return $query->where('is_best_seller', true);
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->relationLoaded('sizes')) {
            return (int) $this->sizes->sum('stock');
        }

        return (int) $this->sizes()->sum('stock');
    }

    /**
     * Safely return gallery images regardless of whether stored as array or double-encoded JSON string.
     *
     * @return array<int, string>
     */
    public function getGalleryImagesAttribute(): array
    {
        $raw = $this->images;

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        $images = is_array($raw) ? array_values(array_filter($raw, fn ($img) => is_string($img) && $img !== '')) : [];

        if (empty($images) && $this->cover_image) {
            return [$this->cover_image];
        }

        if ($this->cover_image && ! in_array($this->cover_image, $images, true)) {
            array_unshift($images, $this->cover_image);
        }

        return $images;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if (! $this->compare_at_price || (float) $this->compare_at_price <= (float) $this->price) {
            return null;
        }

        return (int) round((((float) $this->compare_at_price - (float) $this->price) / (float) $this->compare_at_price) * 100);
    }
}
