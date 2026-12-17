<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'status',
        'is_featured',
        'is_popular',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'status' => 'boolean',
            'is_featured' => 'boolean',
            'is_popular' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            $product->slug = $product->generateSlug();
        });

        static::saving(function (Product $product) {
            if ($product->isDirty('name') || empty($product->slug)) {
                $product->slug = $product->generateSlug();
            }
        });
    }

    protected function generateSlug(): string
    {
        $base = $this->slug ?: $this->name;
        $slug = Str::slug($base, '-', app()->getLocale());

        if (empty($slug)) {
            $slug = Str::slug($base, '-', 'en');
        }

        if (empty($slug)) {
            $slug = 'product-' . Str::random(8);
        }

        $originalSlug = $slug;
        $counter = 1;

        while (self::where('slug', $slug)
            ->when($this->exists, fn($query) => $query->whereKeyNot($this->getKey()))
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(ProductImage::class)->where('is_primary', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        return (float) ($this->discount_price ?? $this->price);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->discount_price || $this->discount_price >= $this->price) {
            return null;
        }

        return (int) round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->images()->where('is_primary', true)->first()
            ?? $this->images()->first();

        return $image && Storage::disk('public')->exists($image->image_path)
            ? asset('storage/' . $image->image_path)
            : asset('images/product-placeholder.svg');
    }
}
