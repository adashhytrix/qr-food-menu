<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Restaurant extends Model
{
 protected $fillable = [
        'name',
        'slug',
        'logo',
        'phone',
        'upi_id',
        'upi_qr_code',
        'address',
        'status',
    ];

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(RestaurantTable::class);
    }
    
public function orders(): HasMany
{
    return $this->hasMany(Order::class);
}
public function staff(): HasMany
{
    return $this->hasMany(Staff::class);
}
public function payments()
{
    return $this->hasMany(Payment::class);
}
public function upiPaymentSubmissions(): HasMany
{
    return $this->hasMany(UpiPaymentSubmission::class);
}
public function subscriptions()
{
    return $this->hasMany(Subscription::class);
}

public function currentSubscription()
{
    return $this->hasOne(Subscription::class)
        ->whereIn('status', ['active', 'trial'])
        ->where(function ($query) {
            $query->whereNull('ends_at')
                ->orWhere('ends_at', '>', now());
        })
        ->latestOfMany();
}

public function subscriptionPayments(): HasMany
{
    return $this->hasMany(SubscriptionPayment::class);
}

public function users(): HasMany
{
    return $this->hasMany(User::class);
}

}
