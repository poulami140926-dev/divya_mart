<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'brand',
        'product_type',
        'sku',
        'price',
        'mrp',
        'cost_price',
        'gst_rate',
        'commission_percentage',
        'stock',
        'stock_quantity',
        'available_stock',
        'low_stock_threshold',
        'image_path',
        'thumbnail_path',
        'gallery_images',
        'shipping_weight',
        'length',
        'width',
        'height',
        'shipping_class',
        'shipping_charge',
        'free_shipping',
        'return_eligible',
        'return_period_days',
        'delivery_restrictions',
        'status',
        'reviewed_by',
        'reviewed_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'mrp' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'gst_rate' => 'decimal:2',
            'commission_percentage' => 'decimal:2',
            'stock' => 'integer',
            'stock_quantity' => 'integer',
            'available_stock' => 'integer',
            'low_stock_threshold' => 'integer',
            'gallery_images' => 'array',
            'free_shipping' => 'boolean',
            'return_eligible' => 'boolean',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'approved')
            ->where(function (Builder $sellerQuery): void {
                $sellerQuery
                    ->whereNull('seller_id')
                    ->orWhereHas('seller', fn (Builder $query) => $query->where('status', 'approved'));
            })
            ->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->whereNull('deleted_at'))
            ->whereDoesntHave('category.parent', fn (Builder $parentQuery) => $parentQuery->whereNotNull('deleted_at'));
    }

    public function getCommissionAmountAttribute(): float
    {
        return (float) $this->price * (float) $this->commission_percentage / 100;
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
