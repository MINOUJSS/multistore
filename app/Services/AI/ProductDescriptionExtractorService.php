<?php

namespace App\Services\AI;

use App\Models\Seller\SellerProducts;

class ProductDescriptionExtractorService
{
    /**
     * Extract structured marketing facts, specs, and attributes from an existing seller product.
     */
    public function extract(SellerProducts $product): array
    {
        $product->loadMissing(['category', 'attributes.attribute', 'variations', 'activeDiscount', 'images']);

        $rawHtml = (string) ($product->description ?? '');
        $shortDesc = trim(strip_tags((string) ($product->short_description ?? '')));

        $bullets = $this->extractListItems($rawHtml);
        $plainLines = $this->extractCleanLines($rawHtml);

        if (empty($bullets)) {
            $bullets = array_values(array_filter($plainLines, function ($line) {
                $len = mb_strlen($line);
                return $len >= 10 && $len <= 140;
            }));
        }

        $specPairs = $this->extractSpecPairs($plainLines);

        foreach ($product->attributes as $productAttr) {
            $label = trim((string) ($productAttr->attribute?->name ?? 'مواصفة'));
            $value = trim((string) ($productAttr->value ?? ''));
            if ($value !== '') {
                $specPairs[] = ['label' => $label, 'value' => $value];
            }
        }

        $variationNames = $product->variations
            ->map(fn ($v) => trim((string) ($v->sku ?: $v->size ?: '')))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (!empty($variationNames)) {
            $specPairs[] = [
                'label' => 'الألوان / المتغيرات',
                'value' => implode('، ', array_slice($variationNames, 0, 5)),
            ];
        }

        $specPairs = $this->deduplicateSpecs($specPairs);
        $activeDiscount = $product->activeDiscount;
        $hasDiscount = !empty($activeDiscount) && (float) $activeDiscount->discount_amount > 0;

        $plainDescription = trim(implode("\n", array_slice($plainLines, 0, 20)));
        if ($plainDescription === '' && $shortDesc !== '') {
            $plainDescription = $shortDesc;
        }

        return [
            'product_name' => (string) $product->name,
            'product_type' => (string) ($product->product_type ?? 'physical'),
            'category_name' => (string) ($product->category?->name ?? ''),
            'short_description' => $shortDesc,
            'plain_description' => $plainDescription,
            'bullets' => array_slice(array_values(array_unique($bullets)), 0, 8),
            'specs' => array_slice($specPairs, 0, 6),
            'variations' => $variationNames,
            'has_discount' => $hasDiscount,
            'original_price' => (float) $product->price,
            'effective_price' => $hasDiscount ? (float) $activeDiscount->discount_amount : (float) $product->price,
            'discount_percentage' => $hasDiscount ? (float) $activeDiscount->discount_percentage : 0.0,
            'free_shipping' => ($product->free_shipping === 'yes'),
            'source_preview' => [
                'has_description' => mb_strlen($plainDescription) > 15 || mb_strlen($shortDesc) > 10,
                'bullets_count' => count($bullets),
                'specs_count' => count($specPairs),
                'has_discount' => $hasDiscount,
                'variations_count' => count($variationNames),
            ],
        ];
    }

    /**
     * Build a complete landing page content payload locally (0 AI credits) from real product facts.
     */
    public function buildContentFromFacts(SellerProducts $product, string $marketingAngle = 'general', ?string $customPrompt = null): array
    {
        $facts = $this->extract($product);
        $name = $facts['product_name'];
        $isDigital = ($facts['product_type'] === 'digital');
        $priceText = number_format($facts['effective_price'], 0) . ' د.ج';

        $heroHeadline = match ($marketingAngle) {
            'pain_relief' => "تخلص من المتاعب مع {$name} — الحل العملي والفعّال لراحتك اليومية",
            'gift' => "أهدِ من تحب التميّز: {$name} بتفاصيل وجودة استثنائية",
            'luxury' => "{$name} — تصميم راقٍ وجودة تليق بذوقك الرفيع",
            'savings' => $facts['has_discount']
                ? "وفر الآن {$facts['discount_percentage']}% على {$name} — عرض لفترة محدودة!"
                : "أفضل قيمة مقابل السعر: احصل على {$name} بسعر {$priceText} فقط",
            'speed' => $isDigital
                ? "احصل على {$name} فوراً وابدأ الاستخدام خلال ثوانٍ!"
                : "اطلب {$name} بسهولة في ثوانٍ واستلمه حتى باب منزلك خلال 24-48 ساعة",
            default => $facts['short_description'] !== ''
                ? "{$name} — {$facts['short_description']}"
                : "اكتشف {$name} بمواصفاته الحقيقية وجودته المضمونة",
        };

        $heroSubheadline = $facts['short_description'] !== ''
            ? $facts['short_description']
            : (!empty($facts['bullets'])
                ? implode(' • ', array_slice($facts['bullets'], 0, 3))
                : "منتج {$name} مصمم ليمنحك أفضل تجربة وأعلى جودة بسعر {$priceText}.");

        if ($customPrompt) {
            $heroSubheadline = trim($customPrompt) . ' — ' . $heroSubheadline;
        }

        $benefits = $this->buildBenefitsFromFacts($facts);
        $specs = !empty($facts['specs']) ? $facts['specs'] : [
            ['label' => 'النوع', 'value' => $facts['category_name'] ?: ($isDigital ? 'منتج رقمي فوري' : 'أصلي مضمون')],
            ['label' => 'التوفر', 'value' => 'متوفر للطلب الفوري'],
            ['label' => $isDigital ? 'التسليم' : 'التوصيل', 'value' => $isDigital ? 'تحميل إلكتروني مباشر' : ($facts['free_shipping'] ? 'شحن مجاني' : 'توصيل لـ 58 ولاية')],
            ['label' => 'السعر', 'value' => $priceText],
        ];

        $painPoints = [
            "صعوبة إيجاد {$name} بالمواصفات الحقيقية الموثوقة في السوق",
            $isDigital
                ? 'ضياع الوقت في البحث عن مصادر غير موثوقة أو ملفات غير مكتملة'
                : 'القلق من شراء منتجات مقلدة أو ضعيفة الجودة بدون إمكانية المعاينة',
            'الحاجة إلى حل عملي يجمع بين الجودة العالية والسعر المناسب',
        ];

        $guarantees = $isDigital
            ? [
                'تسليم رقمي فوري وآلي مباشرة بعد تأكيد الدفع',
                'ملف أصلي عالي الجودة متوافق مع الهاتف والحاسوب والتابلت',
                'دعم فني متواصل للإجابة عن استفساراتك',
            ]
            : [
                $facts['free_shipping'] ? 'شحن مجاني وسريع حتى باب منزلك' : 'توصيل سريع ومضمون لـ 58 ولاية',
                'الدفع عند الاستلام بعد فحص ومعاينة المنتج بكل أمان',
                'ضمان الجودة وخدمة ما بعد البيع للاستبدال في حالة أي خلل',
            ];

        return [
            'hero_headline' => $heroHeadline,
            'hero_subheadline' => $heroSubheadline,
            'pain_points' => $painPoints,
            'benefits' => $benefits,
            'extracted_facts' => $facts['source_preview'],
            'specs' => $specs,
            'guarantees' => $guarantees,
            'testimonials' => [
                ['name' => 'أمين .ب', 'city' => 'الجزائر العاصمة', 'comment' => "المنتج مطابق تماماً للمواصفات المذكورة في الوصف، جودة ممتازة وتعامل راقٍ.", 'rating' => 5],
                ['name' => 'سارة .م', 'city' => 'وهران', 'comment' => "تجربة شراء رائعة وسريعة، أنصح به كل من يبحث عن الجودة.", 'rating' => 5],
                ['name' => 'يوسف .ق', 'city' => 'سطيف', 'comment' => "سعر ممتاز مقارنة بالجودة المقدمة، وصلني في الموعد المحدد.", 'rating' => 5],
            ],
            'cta_title' => $facts['has_discount']
                ? "استفد من خصم {$facts['discount_percentage']}% على {$name} قبل انتهاء العرض!"
                : "اطلب {$name} الآن واستفد من العرض الحالي",
            'cta_button_text' => $isDigital ? 'احصل على نسختك الفورية الآن' : 'اطلب الآن والدفع عند الاستلام',
        ];
    }

    /**
     * Extract clean list items from HTML (<ul><li> / <ol><li>).
     */
    private function extractListItems(string $html): array
    {
        $items = [];
        if (preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $html, $matches)) {
            foreach ($matches[1] as $rawItem) {
                $clean = trim(html_entity_decode(strip_tags($rawItem), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $clean = preg_replace('/\s+/u', ' ', $clean);
                if ($clean !== '') {
                    $items[] = $clean;
                }
            }
        }

        return $items;
    }

    /**
     * Convert Quill/HTML content into clean non-empty lines.
     */
    private function extractCleanLines(string $html): array
    {
        $withBreaks = preg_replace('/<\/(p|div|li|h[1-6]|tr|br)\b[^>]*>|<br\s*\/?>/i', "\n", $html);
        $plain = html_entity_decode(strip_tags((string) $withBreaks), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $rawLines = preg_split('/\r\n|\r|\n/u', $plain) ?: [];

        $lines = [];
        foreach ($rawLines as $line) {
            $clean = trim(preg_replace('/^[\s•\-*✓✔✅🔹🔸⚡]+/u', '', $line));
            $clean = preg_replace('/\s+/u', ' ', (string) $clean);
            if (mb_strlen($clean) >= 4) {
                $lines[] = $clean;
            }
        }

        return array_values(array_unique($lines));
    }

    /**
     * Detect Key: Value specs inside description lines.
     */
    private function extractSpecPairs(array $lines): array
    {
        $specs = [];
        foreach ($lines as $line) {
            if (preg_match('/^([^:：]{2,30})\s*[:：]\s*(.{2,60})$/u', $line, $m)) {
                $specs[] = [
                    'label' => trim($m[1]),
                    'value' => trim($m[2]),
                ];
            }
        }

        return $specs;
    }

    /**
     * Deduplicate spec pairs by normalized label.
     */
    private function deduplicateSpecs(array $specs): array
    {
        $seen = [];
        $result = [];
        foreach ($specs as $spec) {
            $key = mb_strtolower(trim((string) ($spec['label'] ?? '')));
            if ($key === '' || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $result[] = $spec;
        }

        return $result;
    }

    /**
     * Build 4 feature/benefit cards strictly grounded in extracted product facts.
     */
    private function buildBenefitsFromFacts(array $facts): array
    {
        $benefits = [];
        foreach (array_slice($facts['bullets'], 0, 4) as $index => $bullet) {
            $benefits[] = [
                'title' => 'ميزة #' . ($index + 1),
                'description' => $bullet,
            ];
        }

        $defaults = [
            ['title' => 'مطابق للوصف 100%', 'description' => "تصميم وجودة مضمونة لمنتج {$facts['product_name']} كما هو موضح تماماً."],
            ['title' => 'قيمة ممتازة مقابل السعر', 'description' => 'سعر تنافسي مباشر مع أفضل مستوى من الأداء والمتانة.'],
            ['title' => $facts['product_type'] === 'digital' ? 'استلام فوري' : 'توصيل موثوق وسريع', 'description' => $facts['product_type'] === 'digital' ? 'تحميل مباشر فور الدفع دون انتظار.' : 'شحن سريع لـ 58 ولاية مع معاينة قبل الدفع.'],
            ['title' => 'دعم ومتابعة', 'description' => 'فريق جاهز للرد على استفساراتك وتأكيد طلبك بسرعة.'],
        ];

        while (count($benefits) < 4) {
            $benefits[] = $defaults[count($benefits)];
        }

        return $benefits;
    }
}
