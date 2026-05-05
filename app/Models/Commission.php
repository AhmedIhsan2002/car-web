<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    protected $fillable = ['car_id', 'seller_id', 'amount', 'status', 'paid_at'];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
