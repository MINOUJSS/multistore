<?php

namespace App\Http\Controllers\Users\Sellers;

use App\Http\Controllers\Controller;
use App\Models\Seller\SellerProductLandingPage;
use App\Models\Seller\SellerProducts;
use App\Services\AI\GeminiLandingPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SellerLandingPageController extends Controller
{
    protected GeminiLandingPageService $aiService;

    public function __construct(GeminiLandingPageService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Get all landing pages for a specific product
     */
    public function index($productId): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $product = SellerProducts::where('seller_id', $seller->id)->findOrFail($productId);

        $landingPages = SellerProductLandingPage::where('product_id', $product->id)
            ->where('seller_id', $seller->id)
            ->orderBy('id', 'desc')
            ->get();

        $remainingCredits = $this->aiService->getUserRemainingCredits(auth()->user());
        $costPerGeneration = $this->aiService->getCreditsCost();
        $sourceData = $this->aiService->inspectProductSource($product);

        // Build tenant storefront base URL for landing pages
        $tenantId = auth()->user()->tenant_id;
        $tenantData = get_tenant_data($tenantId);
        $primaryDomain = $tenantData?->domains[0]?->domain ?? null;

        $scheme = request()->server('REQUEST_SCHEME') ?: (request()->getScheme() ?: 'http');
        if ($primaryDomain) {
            $tenantUrl = $scheme . '://' . $primaryDomain;
        } else {
            $host = request()->getHost();
            $tenantUrl = $scheme . '://' . $tenantId . '.' . $host;
        }

        $winnerPage = $landingPages
            ->filter(fn ($lp) => $lp->views_count >= 20 && $lp->orders_count > 0)
            ->sortByDesc('conversion_rate')
            ->first()
            ?? $landingPages->where('orders_count', '>', 0)->sortByDesc('conversion_rate')->first();

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image ? asset($product->image) : null,
            ],
            'landing_pages' => $landingPages,
            'remaining_credits' => $remainingCredits,
            'cost_per_generation' => $costPerGeneration,
            'tenant_url' => rtrim($tenantUrl, '/'),
            'ab_url' => rtrim($tenantUrl, '/') . '/lp/ab/' . $product->id,
            'winner_id' => $winnerPage?->id,
            'source_preview' => $sourceData['source_preview'],
        ]);
    }

    /**
     * Generate a new AI landing page for a product
     */
    public function generate(Request $request, $productId): JsonResponse
    {
        $request->validate([
            'marketing_angle' => 'required|string|in:general,pain_relief,gift,luxury,savings,speed,custom',
            'title' => 'nullable|string|max:255',
            'custom_prompt' => 'nullable|string|max:1000',
            'template' => 'nullable|string|in:classic,form_first_cod,luxury_dark',
            'generation_mode' => 'nullable|string|in:ai_enhanced,local_extract',
            'tone' => 'nullable|string|in:ar_standard,ar_dz,fr',
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'ab_enabled' => 'nullable|boolean',
        ]);

        $user = auth()->user();
        $seller = get_seller_data($user->tenant_id);
        $product = SellerProducts::where('seller_id', $seller->id)->findOrFail($productId);

        $mode = $request->input('generation_mode', 'ai_enhanced');
        $cost = $this->aiService->getCreditsCost($mode);
        $availableCredits = $this->aiService->getUserRemainingCredits($user);

        if ($cost > 0 && $availableCredits < $cost) {
            return response()->json([
                'success' => false,
                'message' => "رصيد نقاط الذكاء الاصطناعي غير كافٍ. يتطلب توليد الصفحة {$cost} نقاط، ورصيدك الحالي هو {$availableCredits} نقطة. يرجى شحن باقة نقاط أو اختيار وضع الاستخراج المجاني من وصف المنتج.",
                'remaining_credits' => $availableCredits,
                'required_credits' => $cost,
            ], 422);
        }

        $angle = $request->input('marketing_angle', 'general');
        $customPrompt = $request->input('custom_prompt');
        $tone = $request->input('tone', 'ar_standard');
        $template = $request->input('template', 'classic');
        $primaryColor = $request->input('primary_color', '#B03882');

        $content = $this->aiService->generate($product, $angle, $customPrompt, $mode, $tone);

        if ($cost > 0) {
            $this->aiService->deductCredits($user, $cost);
        }

        $slug = $this->generateUniqueSlug($seller->id, $product->name . '-' . $angle, $product->id);

        $title = $request->filled('title')
            ? $request->input('title')
            : "صفحة هبوط: {$product->name} (" . match ($angle) {
                'pain_relief' => 'زاوية حل المشكلة',
                'gift' => 'زاوية الهدية',
                'luxury' => 'زاوية الفخامة',
                'savings' => 'زاوية التوفير',
                'speed' => 'زاوية السرعة',
                'custom' => 'زاوية مخصصة',
                default => 'زاوية عامة',
            } . ")";

        $landingPage = SellerProductLandingPage::create([
            'seller_id' => $seller->id,
            'product_id' => $product->id,
            'title' => $title,
            'slug' => $slug,
            'marketing_angle' => $angle,
            'template' => $template,
            'hero_headline' => $content['hero_headline'] ?? $product->name,
            'hero_subheadline' => $content['hero_subheadline'] ?? $product->short_description,
            'content_json' => $content,
            'theme_settings' => [
                'primary_color' => $primaryColor,
                'template' => $template,
                'tone' => $tone,
                'generation_mode' => $mode,
                'blocks_order' => $this->aiService->getDefaultBlocksOrder($template),
                'visible_sections' => $this->aiService->getDefaultVisibility(),
                'show_countdown' => true,
                'show_reviews' => true,
            ],
            'status' => 'published',
            'ab_enabled' => $request->boolean('ab_enabled', false),
            'ab_weight' => 50,
            'credits_used' => $cost,
        ]);

        $newRemainingCredits = $this->aiService->getUserRemainingCredits($user);

        return response()->json([
            'success' => true,
            'message' => $cost > 0
                ? "تم توليد صفحة الهبوط بنجاح وتم خصم {$cost} نقاط من رصيدك."
                : 'تم إنشاء صفحة الهبوط بنجاح مجاناً اعتماداً على وصف المنتج الأصلي!',
            'landing_page' => $landingPage,
            'remaining_credits' => $newRemainingCredits,
        ]);
    }

    /**
     * Get landing page data for editing
     */
    public function edit($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $landingPage = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        return response()->json([
            'success' => true,
            'landing_page' => $landingPage,
        ]);
    }

    /**
     * Update landing page content
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'hero_headline' => 'required|string|max:500',
            'hero_subheadline' => 'nullable|string|max:1000',
            'status' => 'required|in:published,draft,paused',
            'template' => 'nullable|string|in:classic,form_first_cod,luxury_dark',
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'ab_enabled' => 'nullable|boolean',
            'ab_weight' => 'nullable|integer|min:10|max:90',
            'cta_button_text' => 'nullable|string|max:120',
            'blocks_order' => 'nullable|array',
            'visible_sections' => 'nullable|array',
        ]);

        $seller = get_seller_data(auth()->user()->tenant_id);
        $landingPage = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        $content = $landingPage->content_json ?? [];
        $theme = $landingPage->theme_settings ?? [];

        if ($request->has('benefits') && is_array($request->benefits)) {
            $content['benefits'] = $request->benefits;
        }
        if ($request->has('faqs') && is_array($request->faqs)) {
            $content['faqs'] = $request->faqs;
        }
        if ($request->has('pain_points') && is_array($request->pain_points)) {
            $content['pain_points'] = $request->pain_points;
        }
        if ($request->filled('cta_button_text')) {
            $content['cta_button_text'] = $request->input('cta_button_text');
        }

        $content['hero_headline'] = $request->hero_headline;
        $content['hero_subheadline'] = $request->hero_subheadline;

        $template = $request->input('template', $landingPage->template ?: 'classic');
        $theme['template'] = $template;
        if ($request->filled('primary_color')) {
            $theme['primary_color'] = $request->input('primary_color');
        }

        $allowedBlocks = ['hero', 'pain_points', 'benefits', 'guarantees', 'testimonials', 'order_form', 'faqs'];
        if ($request->has('blocks_order') && is_array($request->blocks_order)) {
            $filtered = array_values(array_intersect($request->blocks_order, $allowedBlocks));
            foreach ($allowedBlocks as $b) {
                if (!in_array($b, $filtered, true)) {
                    $filtered[] = $b;
                }
            }
            $theme['blocks_order'] = $filtered;
        } elseif ($request->filled('template') && $request->boolean('apply_template_order', false)) {
            $theme['blocks_order'] = $this->aiService->getDefaultBlocksOrder($template);
        }

        if ($request->has('visible_sections') && is_array($request->visible_sections)) {
            $vis = [];
            foreach (['pain_points', 'benefits', 'guarantees', 'testimonials', 'order_form', 'faqs'] as $sec) {
                $vis[$sec] = !empty($request->visible_sections[$sec]);
            }
            $theme['visible_sections'] = $vis;
        }

        $landingPage->update([
            'title' => $request->title,
            'template' => $template,
            'hero_headline' => $request->hero_headline,
            'hero_subheadline' => $request->hero_subheadline,
            'status' => $request->status,
            'ab_enabled' => $request->has('ab_enabled') ? $request->boolean('ab_enabled') : $landingPage->ab_enabled,
            'ab_weight' => $request->filled('ab_weight') ? (int) $request->input('ab_weight') : ($landingPage->ab_weight ?: 50),
            'content_json' => $content,
            'theme_settings' => $theme,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات وإعدادات صفحة الهبوط بنجاح.',
            'landing_page' => $landingPage->fresh(),
        ]);
    }

    /**
     * Clone an existing landing page into an alternate A/B test variant (free).
     */
    public function createAbVariant($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $source = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        $newTemplate = $source->template === 'form_first_cod' ? 'classic' : 'form_first_cod';
        $theme = $source->theme_settings ?? [];
        $theme['template'] = $newTemplate;
        $theme['blocks_order'] = $this->aiService->getDefaultBlocksOrder($newTemplate);

        $slug = $this->generateUniqueSlug($seller->id, $source->slug . '-variant-b', $source->product_id);

        $variant = SellerProductLandingPage::create([
            'seller_id' => $seller->id,
            'product_id' => $source->product_id,
            'title' => $source->title . ' (نسخة B)',
            'slug' => $slug,
            'marketing_angle' => $source->marketing_angle,
            'template' => $newTemplate,
            'hero_headline' => $source->hero_headline,
            'hero_subheadline' => $source->hero_subheadline,
            'content_json' => $source->content_json,
            'theme_settings' => $theme,
            'status' => 'published',
            'ab_enabled' => true,
            'ab_weight' => 50,
            'credits_used' => 0,
        ]);

        $source->update(['ab_enabled' => true, 'status' => 'published']);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء نسخة الاختبار (B) وتفعيل اختبار A/B بين النسختين بنجاح.',
            'landing_page' => $variant,
        ]);
    }

    /**
     * Toggle whether this landing page participates in the product A/B test pool.
     */
    public function toggleAbTest($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $landingPage = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        $newState = !$landingPage->ab_enabled;
        $landingPage->update(['ab_enabled' => $newState]);

        return response()->json([
            'success' => true,
            'ab_enabled' => $newState,
            'message' => $newState ? 'تم إدراج الصفحة في اختبار A/B.' : 'تم استبعاد الصفحة من اختبار A/B.',
        ]);
    }

    /**
     * Promote a winning landing page and pause competing variants for this product.
     */
    public function promoteWinner($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $winner = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        SellerProductLandingPage::where('seller_id', $seller->id)
            ->where('product_id', $winner->product_id)
            ->where('id', '!=', $winner->id)
            ->update([
                'ab_enabled' => false,
                'status' => 'paused',
            ]);

        $winner->update([
            'status' => 'published',
            'ab_enabled' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم اعتماد النسخة الفائزة وإيقاف النسخ المنافسة بنجاح.',
        ]);
    }

    /**
     * Sync specifications, gallery images, and discount-aware data from the original product.
     */
    public function syncFromProduct($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $landingPage = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);
        $product = SellerProducts::where('seller_id', $seller->id)->findOrFail($landingPage->product_id);

        $syncedContent = $this->aiService->syncContentFromProduct($landingPage, $product);
        $landingPage->update(['content_json' => $syncedContent]);

        return response()->json([
            'success' => true,
            'message' => 'تمت مزامنة المواصفات والصور والأسعار من وصف المنتج الأصلي بنجاح.',
            'landing_page' => $landingPage->fresh(),
        ]);
    }

    /**
     * Generate a unique landing page slug for the seller.
     */
    private function generateUniqueSlug(int $sellerId, string $sourceText, int $productId): string
    {
        $baseSlug = Str::slug($sourceText);
        if (empty($baseSlug)) {
            $baseSlug = 'lp-' . $productId . '-' . Str::random(5);
        }

        $slug = $baseSlug;
        $counter = 1;
        while (SellerProductLandingPage::where('seller_id', $sellerId)->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Toggle status between published and paused
     */
    public function toggleStatus($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $landingPage = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        $newStatus = $landingPage->status === 'published' ? 'paused' : 'published';
        $landingPage->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'new_status' => $newStatus,
            'message' => $newStatus === 'published' ? 'تم تفعيل نشر صفحة الهبوط.' : 'تم إيقاف نشر صفحة الهبوط مؤقتاً.',
        ]);
    }

    /**
     * Delete a landing page
     */
    public function destroy($id): JsonResponse
    {
        $seller = get_seller_data(auth()->user()->tenant_id);
        $landingPage = SellerProductLandingPage::where('seller_id', $seller->id)->findOrFail($id);

        $landingPage->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف صفحة الهبوط بنجاح.',
        ]);
    }
}
