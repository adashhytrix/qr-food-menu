<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'restaurant_id',
        'restaurant_table_id',
        'order_number',
        'customer_name',
        'customer_phone',
        'subtotal',
        'tax',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'notes',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(
            RestaurantTable::class,
            'restaurant_table_id'
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    public function payment()
{
    return $this->hasOne(Payment::class);
}

    public function upiPaymentSubmission(): HasOne
    {
        return $this->hasOne(UpiPaymentSubmission::class);
    }
}