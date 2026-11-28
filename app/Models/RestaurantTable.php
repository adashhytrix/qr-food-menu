<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class RestaurantTable extends Model
{
    protected $fillable = [
        'restaurant_id',
        'table_number',
        'qr_token',
        'status',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    public function orders(): HasMany
{
    return $this->hasMany(Order::class);
}
}