<?php

namespace App\Models\Seller;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerOffers extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'title',
        'badge',
        'description',
        'discount_type',
        'offer_type',
        'buy_qty',
        'free_qty',
        'gift_name',
        'bundle_price',
        'free_shipping',
        'discount_value',
        'start_date',
        'end_date',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'buy_qty' => 'integer',
        'free_qty' => 'integer',
        'bundle_price' => 'float',
        'discount_value' => 'float',
        'free_shipping' => 'boolean',
        'sort_order' => 'integer',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Get the seller who owns this offer.
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }

    /**
     * Scope query to active offers within optional validity dates.
     */
    public function scopeActive($query)
    {
        return $query->where('seller_offers.status', 'active')
            ->where(function ($q) {
                $q->whereNull('seller_offers.start_date')
                    ->orWhereDate('seller_offers.start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('seller_offers.end_date')
                    ->orWhereDate('seller_offers.end_date', '>=', now());
            });
    }

    public function products()
    {
        return $this->belongsToMany(SellerProducts::class, 'seller_offer_products', 'offer_id', 'product_id');
    }
}
