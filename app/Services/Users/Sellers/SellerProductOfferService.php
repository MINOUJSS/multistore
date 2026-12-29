<?php

namespace App\Services\Users\Sellers;

use App\Models\Seller\SellerOffers;
use App\Models\Seller\SellerProducts;
use Illuminate\Support\Collection;

class SellerProductOfferService
{
    /**
     * Resolve effective single-unit base price respecting an active product discount.
     */
    public function getEffectiveBasePrice(SellerProducts $product): float
    {
        $product->loadMissing('activeDiscount');
        if ($product->activeDiscount && (float) $product->activeDiscount->discount_amount > 0) {
            return (float) $product->activeDiscount->discount_amount;
        }

        return (float) $product->price;
    }

    /**
     * Get active physical-product offers enriched with calculated storefront display metrics.
     */
    public function getActiveOffersForProduct(SellerProducts $product): Collection
    {
        if ($product->product_type !== 'physical') {
            return collect();
        }

        return $product->activeOffers()
            ->get()
            ->map(function (SellerOffers $offer) use ($product) {
                $pricing = $this->calculateOfferPricing($product, $offer, (int) $offer->buy_qty, 0.0);
                $offer->setAttribute('computed_pricing', $pricing);
                $offer->setAttribute('is_stock_available', ((int) $product->qty >= (int) $pricing['delivered_qty']));

                return $offer;
            });
    }

    /**
     * Find an active, product-scoped offer if valid and sufficiently stocked.
     */
    public function findValidOfferForProduct(SellerProducts $product, ?int $offerId): ?SellerOffers
    {
        if (!$offerId || $product->product_type !== 'physical') {
            return null;
        }

        $offer = $product->activeOffers()
            ->where('seller_offers.id', $offerId)
            ->first();

        if (!$offer) {
            return null;
        }

        $deliveredQty = $this->resolveDeliveredQty($offer);
        if ((int) $product->qty > 0 && (int) $product->qty < $deliveredQty) {
            return null;
        }

        return $offer;
    }

    /**
     * Calculate delivered quantity for an offer.
     */
    public function resolveDeliveredQty(SellerOffers $offer): int
    {
        $buyQty = max(1, (int) $offer->buy_qty);
        $freeQty = $offer->offer_type === 'buy_x_get_y' ? max(0, (int) $offer->free_qty) : 0;

        return $buyQty + $freeQty;
    }

    /**
     * Calculate authoritative unit, subtotal, savings, and shipping perk for a product order/cart line.
     */
    public function calculateOfferPricing(
        SellerProducts $product,
        ?SellerOffers $offer,
        int $requestedQty = 1,
        float $additionalUnitPrice = 0.0
    ): array {
        $baseUnit = $this->getEffectiveBasePrice($product);
        $unitPrice = max(0.0, $baseUnit + $additionalUnitPrice);
        $productFreeShipping = ($product->free_shipping === 'yes');

        if (!$offer) {
            $qty = max(1, $requestedQty);

            return [
                'offer_id' => null,
                'offer_title' => null,
                'offer_type' => null,
                'paid_qty' => $qty,
                'free_qty' => 0,
                'delivered_qty' => $qty,
                'base_unit_price' => round($baseUnit, 2),
                'effective_unit_price' => round($unitPrice, 2),
                'subtotal' => round($unitPrice * $qty, 2),
                'offer_savings' => 0.0,
                'gift_name' => null,
                'free_shipping' => $productFreeShipping,
            ];
        }

        $buyQty = max(1, (int) $offer->buy_qty);
        $freeQty = 0;
        $deliveredQty = $buyQty;
        $subtotal = 0.0;
        $savings = 0.0;
        $giftName = null;

        switch ($offer->offer_type) {
            case 'buy_x_get_y':
                $freeQty = max(0, (int) $offer->free_qty);
                $deliveredQty = $buyQty + $freeQty;
                $subtotal = round($unitPrice * $buyQty, 2);
                $savings = round($unitPrice * $freeQty, 2);
                break;

            case 'gift':
                $subtotal = round($unitPrice * $buyQty, 2);
                $giftName = $offer->gift_name ?: null;
                break;

            case 'fixed_bundle':
                $bundleBase = $offer->bundle_price !== null
                    ? (float) $offer->bundle_price
                    : ($baseUnit * $buyQty);
                $subtotal = max(0.0, round($bundleBase + ($additionalUnitPrice * $buyQty), 2));
                $regularTotal = round($unitPrice * $buyQty, 2);
                $savings = max(0.0, round($regularTotal - $subtotal, 2));
                break;

            case 'percentage':
                $pct = max(0.0, min(100.0, (float) ($offer->discount_value ?? 0)));
                $raw = round($unitPrice * $buyQty, 2);
                $savings = round($raw * ($pct / 100), 2);
                $subtotal = max(0.0, round($raw - $savings, 2));
                break;

            case 'fixed':
                $raw = round($unitPrice * $buyQty, 2);
                $savings = min($raw, max(0.0, (float) ($offer->discount_value ?? 0)));
                $subtotal = max(0.0, round($raw - $savings, 2));
                break;

            default:
                $subtotal = round($unitPrice * $buyQty, 2);
                break;
        }

        $unitEquivalent = $deliveredQty > 0 ? round($subtotal / $deliveredQty, 2) : $unitPrice;

        return [
            'offer_id' => $offer->id,
            'offer_title' => $offer->title,
            'offer_type' => $offer->offer_type,
            'paid_qty' => $buyQty,
            'free_qty' => $freeQty,
            'delivered_qty' => $deliveredQty,
            'base_unit_price' => round($baseUnit, 2),
            'effective_unit_price' => $unitEquivalent,
            'subtotal' => $subtotal,
            'offer_savings' => $savings,
            'gift_name' => $giftName,
            'free_shipping' => $productFreeShipping || (bool) $offer->free_shipping,
        ];
    }

    /**
     * Synchronize physical-product offers from the Seller Dashboard Add/Edit form.
     */
    public function syncProductOffers(SellerProducts $product, array $offersInput): void
    {
        $existingIds = $product->offers()->pluck('seller_offers.id')->all();

        if ($product->product_type !== 'physical') {
            $product->offers()->detach();
            $this->deleteOrphanedOffers($existingIds, (int) $product->seller_id);
            return;
        }

        $syncedIds = [];
        $orderIndex = 0;

        foreach ($offersInput as $row) {
            if (!is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $offerType = (string) ($row['offer_type'] ?? 'buy_x_get_y');
            if (!in_array($offerType, ['buy_x_get_y', 'gift', 'fixed_bundle', 'percentage', 'fixed'], true)) {
                $offerType = 'buy_x_get_y';
            }

            $buyQty = max(1, (int) ($row['buy_qty'] ?? 1));
            $freeQty = $offerType === 'buy_x_get_y' ? max(1, (int) ($row['free_qty'] ?? 1)) : 0;
            $giftName = $offerType === 'gift' ? trim((string) ($row['gift_name'] ?? '')) : null;
            $bundlePrice = $offerType === 'fixed_bundle' && isset($row['bundle_price']) && $row['bundle_price'] !== ''
                ? max(0.0, (float) $row['bundle_price'])
                : null;
            $discountValue = in_array($offerType, ['percentage', 'fixed'], true)
                ? max(0.0, (float) ($row['discount_value'] ?? 0))
                : 0.0;

            $payload = [
                'seller_id' => $product->seller_id,
                'title' => $title,
                'badge' => !empty($row['badge']) ? trim((string) $row['badge']) : null,
                'description' => !empty($row['description']) ? trim((string) $row['description']) : null,
                'discount_type' => $offerType === 'fixed' ? 'fixed' : 'percentage',
                'offer_type' => $offerType,
                'buy_qty' => $buyQty,
                'free_qty' => $freeQty,
                'gift_name' => $giftName ?: null,
                'bundle_price' => $bundlePrice,
                'discount_value' => $discountValue,
                'free_shipping' => !empty($row['free_shipping']),
                'start_date' => !empty($row['start_date']) ? $row['start_date'] : null,
                'end_date' => !empty($row['end_date']) ? $row['end_date'] : null,
                'status' => (!isset($row['status']) || $row['status'] === 'active' || $row['status'] === '1' || $row['status'] === true)
                    ? 'active'
                    : 'inactive',
                'sort_order' => $orderIndex++,
            ];

            $offerId = !empty($row['id']) ? (int) $row['id'] : null;
            if ($offerId && in_array($offerId, $existingIds, true)) {
                $offer = SellerOffers::where('id', $offerId)
                    ->where('seller_id', $product->seller_id)
                    ->first();
                if ($offer) {
                    $offer->update($payload);
                    $syncedIds[] = $offer->id;
                    continue;
                }
            }

            $offer = SellerOffers::create($payload);
            $syncedIds[] = $offer->id;
        }

        $product->offers()->sync($syncedIds);

        $removedIds = array_diff($existingIds, $syncedIds);
        $this->deleteOrphanedOffers($removedIds, (int) $product->seller_id);
    }

    /**
     * Delete offers detached from this product if no other product references them.
     */
    public function deleteOrphanedOffers(array $offerIds, int $sellerId): void
    {
        if (empty($offerIds)) {
            return;
        }

        foreach ($offerIds as $offerId) {
            $offer = SellerOffers::where('id', (int) $offerId)
                ->where('seller_id', $sellerId)
                ->first();
            if ($offer && !$offer->products()->exists()) {
                $offer->delete();
            }
        }
    }
}
