<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector',
        'sector_tag',
        'sector_title',
        'sector_icon',
        'card_style',
        'title',
        'short_description',
        'whatsapp_name',
        'whatsapp_details',
        'price_label',
        'image_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getImageSrcAttribute(): ?string
    {
        if (empty($this->image_url)) {
            return null;
        }

        if (str_starts_with($this->image_url, 'http://') || str_starts_with($this->image_url, 'https://') || str_starts_with($this->image_url, '/')) {
            return $this->image_url;
        }

        return asset('storage/'.$this->image_url);
    }

    public function getWhatsappNameAttribute($value): string
    {
        return $value ?: $this->title;
    }
}
