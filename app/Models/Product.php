<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'price', 'discount', 'stock',
        'description', 'category_id', 'image',
        'is_active', 'best_seller', 'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount' => 'decimal:2',
            'is_active' => 'boolean',
            'best_seller' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://'))) {
            return $this->image;
        }
        return Storage::url($this->image);
    }

    public function getFinalPriceAttribute(): float
    {
        if ($this->discount && $this->discount > 0) {
            return (float) $this->price - (float) $this->discount;
        }
        return (float) $this->price;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->discount && $this->discount > 0 && $this->price > 0) {
            return (int) round(($this->discount / $this->price) * 100);
        }
        return null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBestSeller($query)
    {
        return $query->where('best_seller', true)
            ->orWhere('sold_count', '>', 0)
            ->orderByDesc('sold_count');
    }
}
