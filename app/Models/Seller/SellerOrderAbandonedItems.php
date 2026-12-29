<?php

namespace App\Models\Seller;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerOrderAbandonedItems extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'product_id',
        'product_type',
        'variation_id',
        'attribute_id',
        'offer_id',
        'offer_title',
        'free_qty',
        'gift_name',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public function offer()
    {
        return $this->belongsTo(SellerOffers::class, 'offer_id');
    }

    public function order()
    {
        return $this->belongsTo(SellerOrderAbandoned::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(SellerProducts::class, 'product_id');
    }

    public function variation()
    {
        return $this->belongsTo(SellerProductVariations::class, 'variation_id');
    }

    public function attribute()
    {
        return $this->belongsTo(SellerProductAttributes::class, 'attribute_id');
    }
}
