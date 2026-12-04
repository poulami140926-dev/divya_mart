<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomeBanner extends Model
{
    protected $fillable = [
        'eyebrow',
        'title',
        'description',
        'image_path',
        'button_text',
        'link_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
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
