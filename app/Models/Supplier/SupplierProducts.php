<?php

namespace App\Models\Supplier;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;


class SupplierProducts extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'cost',
        'image',
        'disk',
        'qty',
        'minimum_order_qty',
        'condition',
        'free_shipping',
        'status',
        'show_in_marketplace',
    ];

    public function offers()
    {
        return $this->belongsToMany(SupplierOffers::class, 'supplier_offer_products', 'product_id', 'offer_id')
            ->orderBy('supplier_offers.sort_order')
            ->orderBy('supplier_offers.id');
    }

    /**
     * Get currently active quantity/gift offers attached to this product.
     */
    public function activeOffers()
    {
        return $this->belongsToMany(SupplierOffers::class, 'supplier_offer_products', 'product_id', 'offer_id')
            ->active()
            ->orderBy('supplier_offers.sort_order')
            ->orderBy('supplier_offers.id');
    }
      // العلاقة مع المورد
      public function supplier()
      {
          return $this->belongsTo(Supplier::class);
      }
  
      // العلاقة مع الفئة
      public function category()
      {
          return $this->belongsTo(Category::class);
      }
      //
      public function variations()
      {
          return $this->hasMany(SupplierProductVariations::class, 'product_id');
      }
  
      public function attributes()
      {
          return $this->hasMany(SupplierProductAttributes::class, 'product_id');
      }

      //
      public function images()
      {
          return $this->hasMany(SupplierProductImages::class, 'product_id');
      }
      //
      public function videos()
      {
          return $this->hasMany(SupplierProductVideos::class, 'product_id');
      }
      //
      public function ratings()
      {
          return $this->hasMany(SupplierProductsReviews::class, 'product_id');
      }
      //
      public function discount()
      {
          return $this->hasOne(SupplierProductDiscounts::class, 'product_id');
      }
  
      public function activeDiscount()
      {
          return $this->hasOne(SupplierProductDiscounts::class, 'product_id')
                      ->where('status', 'active')
                      ->whereDate('start_date', '<=', now())
                      ->whereDate('end_date', '>=', now());
      }
      //
      public function visits()
      {
          return $this->hasMany(SupplierProductsVisits::class, 'product_id');
      }
  
      public function visitCount()
      {
          return $this->visits()->count();
      }
    //
    public function reviews()
    {
        return $this->hasMany(SupplierProductsReviews::class, 'product_id');
    }

    public function orderItems()
    {
        return $this->hasMany(SupplierOrderItems::class, 'product_id');
    }
}
