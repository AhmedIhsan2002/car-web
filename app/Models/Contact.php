<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'message', 'car_id', 'status'];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
