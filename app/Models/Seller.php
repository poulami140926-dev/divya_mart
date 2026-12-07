<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'application_number',
        'full_name',
        'email',
        'phone',
        'alternate_phone',
        'shop_name',
        'shop_slug',
        'business_type',
        'primary_category',
        'commission_percentage',
        'shop_description',
        'shop_logo',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'pincode',
        'gstin',
        'pan_number',
        'bank_account_name',
        'bank_name',
        'bank_account_number',
        'ifsc_code',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'commission_percentage' => 'decimal:2',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function categoryRequests(): HasMany
    {
        return $this->hasMany(SellerCategoryRequest::class);
    }
}
