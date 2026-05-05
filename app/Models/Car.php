<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'title', 'description', 'price', 'year', 'mileage',
        'fuel_type', 'transmission', 'color', 'condition',
        'brand_id', 'seller_id', 'is_sold', 'views_count'
    ];

    // العلاقات
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class);
    }

    public function commission(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    // الصورة الرئيسية
    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }
}
