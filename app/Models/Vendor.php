<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'store_name', 'store_slug', 'store_description', 'store_logo',
        'store_banner', 'phone', 'address', 'city', 'state', 'country',
        'zip_code', 'commission_rate', 'total_sales', 'total_earnings',
        'current_balance', 'status', 'verified_at'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'commission_rate' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasManyThrough(OrderItem::class, Product::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function getStoreUrlAttribute()
    {
        return route('vendor.store', $this->store_slug);
    }
}