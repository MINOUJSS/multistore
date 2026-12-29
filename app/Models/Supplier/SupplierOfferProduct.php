<?php

namespace App\Models\Supplier;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierOfferProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'product_id',
    ];
}
