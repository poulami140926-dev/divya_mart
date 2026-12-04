<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Promotion extends Model
{
    protected $fillable = [
        'placement',
        'label',
        'title',
        'highlighted_text',
        'description',
        'image_path',
        'button_text',
        'link_url',
        'discount_percentage',
        'supporting_text',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_percentage' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return str_starts_with($this->image_path, 'img/')
            ? asset($this->image_path)
            : Storage::disk('public')->url($this->image_path);
    }
}
