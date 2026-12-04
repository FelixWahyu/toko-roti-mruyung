<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CafeMenu extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_best_seller' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:0',
    ];

    /**
     * Get the category label in Indonesian.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'coffee' => 'Coffee',
            'non-coffee' => 'Non-Coffee',
            'food' => 'Makanan',
            'snack' => 'Snack',
            default => $this->category,
        };
    }

    /**
     * Get the formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Get the image URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return \Illuminate\Support\Facades\Storage::url($this->image);
    }

    /**
     * Scope to get only active menus.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get only best seller menus.
     */
    public function scopeBestSeller($query)
    {
        return $query->where('is_best_seller', true);
    }
}
