<?php

namespace App\Models\Seller;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Models\Category;

class SellerProducts extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;
    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'cost',
        'image',
        'disk',
        'file',
        'file_disk',
        'qty',
        'minimum_order_qty',
        'condition',
        'free_shipping',
        'status',
        'show_in_marketplace',
    ];

    public function offers()
    {
        return $this->belongsToMany(SellerOffers::class, 'seller_offer_products', 'product_id', 'offer_id')
            ->orderBy('seller_offers.sort_order')
            ->orderBy('seller_offers.id');
    }

    /**
     * Get currently active quantity/gift offers attached to this physical product.
     */
    public function activeOffers()
    {
        return $this->belongsToMany(SellerOffers::class, 'seller_offer_products', 'product_id', 'offer_id')
            ->active()
            ->orderBy('seller_offers.sort_order')
            ->orderBy('seller_offers.id');
    }

    // العلاقة مع المورد
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    // العلاقة مع الفئة
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variations()
    {
        return $this->hasMany(SellerProductVariations::class, 'product_id');
    }

    public function attributes()
    {
        return $this->hasMany(SellerProductAttributes::class, 'product_id');
    }

    public function images()
    {
        return $this->hasMany(SellerProductImages::class, 'product_id');
    }

    public function videos()
    {
        return $this->hasMany(SellerProductVideos::class, 'product_id');
    }

    public function ratings()
    {
        return $this->hasMany(SellerProductReviews::class, 'product_id');
    }

    public function discount()
    {
        return $this->hasOne(SellerProductDiscounts::class, 'product_id');
    }

    public function activeDiscount()
    {
        return $this->hasOne(SellerProductDiscounts::class, 'product_id')
                    ->where('status', 'active')
                    ->whereDate('start_date', '<=', now())
                    ->whereDate('end_date', '>=', now());
    }

    public function landingPages()
    {
        return $this->hasMany(SellerProductLandingPage::class, 'product_id');
    }

    public function visits()
    {
        return $this->hasMany(SellerProductsVisits::class, 'product_id');
    }

    public function visitCount()
    {
        return $this->visits()->count();
    }

    public function reviews()
    {
        return $this->hasMany(SellerProductReviews::class, 'product_id');
    }

    public function orderItems()
    {
        return $this->hasMany(SellerOrderItems::class, 'product_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('digital-files')->singleFile();
    }

    /**
     * Check if this digital product has an available file on Cloudflare R2 or local storage.
     */
    public function hasDigitalFileAvailable(): bool
    {
        return is_digital_product_file_available($this);
    }
}
