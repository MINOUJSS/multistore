<?php

namespace App\Models\Seller;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerOfferProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'product_id',
    ];
}
