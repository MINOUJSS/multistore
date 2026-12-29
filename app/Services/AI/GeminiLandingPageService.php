<?php

namespace App\Services\AI;

use App\Models\Seller\SellerProductLandingPage;
use App\Models\Seller\SellerProducts;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GeminiLandingPageService
{
    protected string $apiKey;
    protected string $model;
    protected int $creditsCost = 10;
    protected ProductDescriptionExtractorService $extractor;

    public function __construct(?ProductDescriptionExtractorService $extractor = null)
    {
        $this->apiKey = (string) (config('services.gemini.api_key') ?: env('GEMINI_API_KEY', ''));
        $this->model = (string) env('GEMINI_MODEL', 'gemini-1.5-flash');
        $this->extractor = $extractor ?? new ProductDescriptionExtractorService();
    }

    /**
     * Get remaining AI credits for a user
     */
    public function getUserRemainingCredits(User $user): int
    {
        return (int) $user->servicePurchases()
            ->where('status', 'active')
            ->whereHas('service', fn($q) => $q->where('category', 'ai_tools'))
            ->sum('credits_remaining');
    }

    /**
     * Cost in credits per generation
     */
    public function getCreditsCost(string $mode = 'ai_enhanced'): int
    {
        return $mode === 'local_extract' ? 0 : $this->creditsCost;
    }

    /**
     * Expose source extractor summary for UI preview before generating.
     */
    public function inspectProductSource(SellerProducts $product): array
    {
        return $this->extractor->extract($product);
    }

    /**
     * Return default dynamic block order for a chosen landing template.
     */
    public function getDefaultBlocksOrder(string $template = 'classic'): array
    {
        return match ($template) {
            'form_first_cod' => ['hero', 'order_form', 'benefits', 'pain_points', 'guarantees', 'testimonials', 'faqs'],
            'luxury_dark' => ['hero', 'pain_points', 'benefits', 'testimonials', 'guarantees', 'order_form', 'faqs'],
            default => ['hero', 'pain_points', 'benefits', 'guarantees', 'testimonials', 'order_form', 'faqs'],
        };
    }

    /**
     * Return default visibility toggles for dynamic landing page blocks.
     */
    public function getDefaultVisibility(): array
    {
        return [
            'pain_points' => true,
            'benefits' => true,
            'guarantees' => true,
            'testimonials' => true,
            'order_form' => true,
            'faqs' => true,
        ];
    }

    /**
     * Deduct credits from user's active purchases
     */
    public function deductCredits(User $user, int $amount): bool
    {
        $purchases = $user->servicePurchases()
            ->where('status', 'active')
            ->where('credits_remaining', '>', 0)
            ->whereHas('service', fn($q) => $q->where('category', 'ai_tools'))
            ->orderBy('id', 'asc')
            ->get();

        $needed = $amount;
        foreach ($purchases as $purchase) {
            if ($needed <= 0) {
                break;
            }
            $take = min($purchase->credits_remaining, $needed);
            $purchase->consumeCredits($take);
            $needed -= $take;
        }

        return $needed === 0;
    }

    /**
     * Generate structured landing page content using Gemini API or zero-cost local extractor.
     */
    public function generate(
        SellerProducts $product,
        string $marketingAngle = 'general',
        ?string $customPrompt = null,
        string $mode = 'ai_enhanced',
        string $tone = 'ar_standard'
    ): array {
        $angleLabel = match ($marketingAngle) {
            'pain_relief' => 'حل المشكلة وتخفيف الألم والراحة القصوى',
            'gift' => 'الهدية المثالية والفاخرة لشخص عزيز',
            'luxury' => 'الفخامة، الأناقة العصرية والمكانة الاجتماعية',
            'savings' => 'التوفير الاقتصادي وأعلى قيمة بأفضل سعر',
            'speed' => 'السرعة الفائقة وتوفير الوقت والسهولة',
            default => 'التسويق الشامل المقنع وإبراز القيمة العالية للمنتج',
        };

        $extractedFacts = $this->extractor->extract($product);
        $content = null;

        if ($mode !== 'local_extract' && !empty($this->apiKey)) {
            try {
                $response = $this->callGeminiApi($product, $angleLabel, $customPrompt, $extractedFacts, $tone);
                if (!empty($response)) {
                    $content = $response;
                }
            } catch (\Throwable $e) {
                Log::error('Gemini API call failed, using smart local extractor fallback: ' . $e->getMessage());
            }
        }

        if (!$content) {
            $content = $this->extractor->buildContentFromFacts($product, $marketingAngle, $customPrompt);
        }

        $content['extracted_facts'] = $extractedFacts['source_preview'];
        $content['gallery_images'] = $this->buildGalleryImages($product);

        if (empty($content['specs']) && !empty($extractedFacts['specs'])) {
            $content['specs'] = $extractedFacts['specs'];
        }

        return $content;
    }

    /**
     * Synchronize specs, gallery images, and discount-aware bundles from the latest product record.
     */
    public function syncContentFromProduct(SellerProductLandingPage $landingPage, SellerProducts $product): array
    {
        $facts = $this->extractor->extract($product);
        $content = $landingPage->content_json ?? [];

        $productGallery = $this->buildGalleryImages($product);
        if (!empty($productGallery)) {
            $content['gallery_images'] = $productGallery;
        }

        if (!empty($facts['specs'])) {
            $content['specs'] = $facts['specs'];
        }

        $content['extracted_facts'] = $facts['source_preview'];
        $content['synced_at'] = now()->toDateTimeString();

        return $content;
    }

    /**
     * Assemble product gallery image URLs from the product's actual media.
     */
    protected function buildGalleryImages(SellerProducts $product): array
    {
        $galleryImages = [];
        if ($product->image) {
            $galleryImages[] = asset($product->image);
        }
        if ($product->relationLoaded('images') || $product->images()->exists()) {
            foreach ($product->images as $img) {
                if (!empty($img->image_path)) {
                    $galleryImages[] = asset($img->image_path);
                }
            }
        }

        return array_values(array_unique($galleryImages));
    }

    /**
     * Call Google Gemini API grounded strictly in extracted product facts and language tone.
     */
    protected function callGeminiApi(
        SellerProducts $product,
        string $angleLabel,
        ?string $customPrompt = null,
        array $extractedFacts = [],
        string $tone = 'ar_standard'
    ): ?array {
        $toneInstruction = match ($tone) {
            'ar_dz' => 'اكتب بالدارجة الجزائرية المهذبة والقريبة من المستهلك الجزائري بشكل احترافي ومقنع.',
            'fr' => 'Write persuasive e-commerce copy in clean, natural French suitable for Algerian shoppers.',
            default => 'اكتب باللغة العربية الفصحى التسويقية السلسة والمقنعة.',
        };

        $systemInstruction = "أنت خبير محترف ومستشار عالمي في كتابة نصوص صفحات الهبوط الإعلانية والتسويقية فائقة التحويل (CRO Landing Page Copywriter).
مهمتك هي تحليل وصف المنتج الأصلي والمواصفات المستخرجة وتوليد محتوى صفحة هبوط دقيقة وملتزمة بالحقائق الحقيقية للمنتج بدون اختراع مواصفات مناقضة.
{$toneInstruction}
يجب أن ترجع المخرجات حصراً بتنسيق JSON نظيف وبدون أي وسوم markdown إضافية.";

        $factsBullets = !empty($extractedFacts['bullets']) ? implode("\n- ", $extractedFacts['bullets']) : 'لا توجد نقاط مصفّاة';
        $factsSpecs = !empty($extractedFacts['specs'])
            ? collect($extractedFacts['specs'])->map(fn ($s) => "{$s['label']}: {$s['value']}")->implode(' | ')
            : 'غير محددة';
        $effectivePrice = $extractedFacts['effective_price'] ?? $product->price;
        $discountNote = !empty($extractedFacts['has_discount'])
            ? "يوجد خصم نشط بنسبة {$extractedFacts['discount_percentage']}% (السعر قبل الخصم {$product->price} د.ج، وبعد الخصم {$effectivePrice} د.ج)"
            : "السعر الحالي: {$effectivePrice} د.ج";
        $isDigital = ($product->product_type === 'digital');
        $deliveryContext = $isDigital
            ? 'المنتج رقمي بالكامل: التسليم فوري عبر البريد والتحميل المباشر، والدفع إلكتروني/تحويل ولا يوجد شحن ملموس أو دفع عند الاستلام.'
            : 'المنتج ملموس فيزيائي: يدعم التوصيل السريع والدفع عند الاستلام مع إمكانية المعاينة.';

        $prompt = "بيانات المنتج الأصلي المستخرجة:
- اسم المنتج: {$product->name}
- الفئة: " . ($extractedFacts['category_name'] ?? 'عامة') . "
- نوع المنتج: {$deliveryContext}
- {$discountNote}
- الوصف المختصر: " . ($extractedFacts['short_description'] ?? '') . "
- النقاط المستخرجة من الوصف الأصلي:
- {$factsBullets}
- المواصفات والسمات الحقيقية للمنتج: {$factsSpecs}
- النص النظيف للوصف الأصلي: " . mb_substr((string) ($extractedFacts['plain_description'] ?? strip_tags((string) $product->description)), 0, 1500) . "
- الزاوية التسويقية المطلوبة: {$angleLabel}
" . ($customPrompt ? "- تعليمات إضافية من البائع: {$customPrompt}\n" : "") . "
المطلوب صياغة محتوى صفحة هبوط بالتنسيق التالي في JSON:
{
  \"hero_headline\": \"عنوان رئيسي إعلاني جذاب وفائق الإقناع يخاطب الزاوية المطلوبة مباشرة\",
  \"hero_subheadline\": \"عنوان فرعي يشرح الفائدة المباشرة للزبون وكيف يحل المنتج مشكلته باحتراف\",
  \"pain_points\": [
    \"نقطة ألم أو مشكلة يعاني منها الزبون بدون هذا المنتج 1\",
    \"نقطة ألم أو مشكلة 2\",
    \"نقطة ألم أو مشكلة 3\"
  ],
  \"benefits\": [
    {\"title\": \"الميزة الأولى\", \"description\": \"شرح كيف تحقق هذه الميزة الراحة والنتيجة الفورية للمشتري\"},
    {\"title\": \"الميزة الثانية\", \"description\": \"شرح فائدة الميزة الثانية\"},
    {\"title\": \"الميزة الثالثة\", \"description\": \"شرح فائدة الميزة الثالثة\"},
    {\"title\": \"الميزة الرابعة\", \"description\": \"شرح فائدة الميزة الرابعة\"}
  ],
  \"specs\": [
    {\"label\": \"النوع\", \"value\": \"أصلي معتمد\"},
    {\"label\": \"التوافق\", \"value\": \"متعدد الاستخدامات ومناسب للجميع\"},
    {\"label\": \"الضمان\", \"value\": \"ضمان المعاينة قبل الاستلام\"},
    {\"label\": \"التوصيل\", \"value\": \"سريع ومباشر حتى باب منزلك\"}
  ],
  \"guarantees\": [
    \"الدفع عند الاستلام بعد معاينة المنتج وفحصه بكل أمان\",
    \"توصيل سريع وموثوق إلى باب منزلك\",
    \"ضمان الجودة وخدمة ما بعد البيع\"
  ],
  \"testimonials\": [
    {\"name\": \"محمد .ع\", \"city\": \"الجزائر العاصمة\", \"comment\": \"منتج فاق توقعاتي من حيث الجودة وسرعة التوصيل، أنصح به بشدة!\", \"rating\": 5},
    {\"name\": \"سارة .ب\", \"city\": \"وهران\", \"comment\": \"حل لي مشكلة كنت أعاني منها منذ فترة طويلة، تجربة ممتازة وتعامل محترم.\", \"rating\": 5},
    {\"name\": \"كريم .م\", \"city\": \"قسنطينة\", \"comment\": \"جودة عالية وسعر مناسب جداً، استلمت طلبي في وقت قياسي.\", \"rating\": 5}
  ],
  \"faqs\": [
    {\"question\": \"كيف يتم استلام المنتج والدفع؟\", \"answer\": \"التوصيل متاح حتى باب منزلك، والدفع يكون نقداً بعد استلامك للمنتج ومعاينته شخصياً.\"},
    {\"question\": \"ما هي مدة التوصيل المتوقعة؟\", \"answer\": \"يتم تجهيز وشحن طلبك فوراً وتصل الشحنة خلال 24 إلى 48 ساعة حسب ولايتك.\"},
    {\"question\": \"ماذا لو وجدت أي مشكلة في المنتج؟\", \"answer\": \"فريق خدمة العملاء لدينا مستعد لخدمتك في أي وقت مع إمكانية الاستبدال الفوري في حالة وجود أي عيب مصنعي.\"}
  ],
  \"cta_title\": \"سارع بالطلب الآن واستفد من العرض الحصري قبل نفاد المخزون\",
  \"cta_button_text\": \"اطلب الآن والدفع عند الاستلام\"
}";

        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $systemInstruction . "\n\n" . $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.7,
            ]
        ];

        $res = Http::timeout(30)->post($endpoint, $payload);

        if ($res->successful()) {
            $json = $res->json();
            $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if ($text) {
                $decoded = json_decode($text, true);
                if (is_array($decoded) && isset($decoded['hero_headline'])) {
                    return $decoded;
                }
            }
        }

        return null;
    }

    /**
     * Generate high-quality marketing copy fallback based on proven CRO frameworks
     */
    protected function generateIntelligentFallback(SellerProducts $product, string $angleLabel): array
    {
        $name = $product->name;
        $price = number_format($product->price, 0) . ' د.ج';

        return [
            'hero_headline' => "اكتشف القوة الحقيقية لـ {$name} - الحل الأمثل المصمم لراحتك وتميزك اليومي",
            'hero_subheadline' => "انضم إلى مئات العملاء السعداء الذين غيروا روتينهم اليومي بفضل الجودة الاستثنائية والنتائج المضمونة لـ {$name}.",
            'pain_points' => [
                "تعب وإحباط من المنتجات المقلدة وضعيفة الجودة التي لا تدوم طويلاً",
                "الحاجة إلى حل عملي، مريح وسريع يوفر عليك الوقت والجهد كل يوم",
                "البحث عن صفقة تجمع بين الجودة الفائقة والسعر العادل مع راحة بال تامة"
            ],
            'benefits' => [
                [
                    'title' => 'جودة أصلية ومتانة تدوم',
                    'description' => "تم تصنيع {$name} بأعلى معايير الدقة لضمان أداء مثالي واستخدام موثوق يدوم طويلاً دون أي تراجع."
                ],
                [
                    'title' => 'تصميم عصري ومريح',
                    'description' => 'مظهر أنيق يلائم نمط حياتك ويوفر لك أقصى درجات الراحة والعملية في كل لحظة استخدام.'
                ],
                [
                    'title' => 'نتائج ملحوظة من أول استخدام',
                    'description' => 'ستشعر بالفرق الإيجابي فور تجربتك الأولى دون أي تعقيدات أو انتظار.'
                ],
                [
                    'title' => 'أفضل قيمة مقابل السعر',
                    'description' => "احصل على كامل المميزات بسعر استثنائي يبلغ {$price} فقط مع خدمة دعم متميزة."
                ],
            ],
            'specs' => [
                ['label' => 'النوع', 'value' => 'أصلي معتمد'],
                ['label' => 'التوافق', 'value' => 'متعدد الاستخدامات ومناسب للجميع'],
                ['label' => 'الضمان', 'value' => 'ضمان المعاينة قبل الاستلام'],
                ['label' => 'التوصيل', 'value' => 'سريع ومباشر حتى باب منزلك']
            ],
            'guarantees' => [
                'الدفع عند الاستلام: لا تدفع أي دينار حتى تعاين وتفحص طلبك أمام الموزع',
                'توصيل سريع ومضمون إلى 58 ولاية حتى باب منزلك أو مكتبك',
                'ضمان الجودة وخدمة ما بعد البيع للإجابة عن كل استفساراتكم'
            ],
            'testimonials' => [
                ['name' => 'أمين .ب', 'city' => 'الجزائر العاصمة', 'comment' => "صراحة المنتج رائع جداً وفاقت جودته توقعاتي، التوصيل كان سريعاً والتعامل قمة في الاحترافية.", 'rating' => 5],
                ['name' => 'ياسمين .ق', 'city' => 'سطيف', 'comment' => "حل ممتاز وعملي جداً، أنصح الجميع بتجربته دون تردد، شكراً جزيلاً لكم!", 'rating' => 5],
                ['name' => 'رضا .م', 'city' => 'وهران', 'comment' => "أفضل استثمار قمت به هذا الشهر، القيمة مقابل السعر ممتازة جداً.", 'rating' => 5],
            ],
            'faqs' => [
                [
                    'question' => 'كيف تتم عملية الطلب والاستلام؟',
                    'answer' => 'الأمر في غاية السهولة: املأ الاستمارة أسفل الصفحة، سيتصل بك فريقنا لتأكيد طلبك، ثم يصلك الطرد حتى باب منزلك وتدفع عند الاستلام.'
                ],
                [
                    'question' => 'كم تستغرق مدة التوصيل؟',
                    'answer' => 'التوصيل يتم خلال 24 إلى 48 ساعة لمعظم الولايات، مع متابعة دقيقة للشحنة حتى وصولها إليك.'
                ],
                [
                    'question' => 'هل يمكنني معاينة المنتج قبل الدفع؟',
                    'answer' => 'نعم بالتأكيد! يمكنك فحص الطرد عند استلامه للتأكد التام من مطابقته ومحتواه قبل دفع المبلغ للموزع.'
                ]
            ],
            'cta_title' => 'لا تدع العرض يفوتك - اطلب الآن واستفد من التخفيض الحصري قبل نفاد الكمية!',
            'cta_button_text' => 'اضغط هنا للطلب والدفع عند الاستلام'
        ];
    }

    /**
     * Get high-converting COD pricing bundles (discount-aware).
     */
    public function getDefaultBundles(SellerProducts $product): array
    {
        $product->loadMissing('activeDiscount');
        $price = ($product->activeDiscount && (float) $product->activeDiscount->discount_amount > 0)
            ? (float) $product->activeDiscount->discount_amount
            : (float) $product->price;

        return [
            [
                'qty' => 1,
                'title' => 'قطعة واحدة',
                'subtitle' => 'الخيار الأساسي',
                'badge' => '',
                'unit_price' => $price,
                'total_price' => $price,
                'save_amount' => 0,
                'shipping_note' => 'توصيل سريع لـ 58 ولاية',
                'is_popular' => false,
            ],
            [
                'qty' => 2,
                'title' => 'قطعتين',
                'subtitle' => 'الخيار الأكثر طلباً وراحة',
                'badge' => 'الأكثر طلباً 🔥',
                'unit_price' => round($price * 0.85),
                'total_price' => round($price * 2 * 0.85),
                'save_amount' => round($price * 2 * 0.15),
                'shipping_note' => 'تخفيض 15% + أولوية تجهيز الطرد',
                'is_popular' => true,
            ],
            [
                'qty' => 3,
                'title' => '3 قطع',
                'subtitle' => 'حزمة التوفير القصوى',
                'badge' => 'أعلى توفير 🎁',
                'unit_price' => round($price * 0.75),
                'total_price' => round($price * 3 * 0.75),
                'save_amount' => round($price * 3 * 0.25),
                'shipping_note' => 'تخفيض 25% + توصيل مخفض/مجاني',
                'is_popular' => false,
            ]
        ];
    }

    /**
     * Get default frequently asked questions
     */
    public function getDefaultFaqs(SellerProducts $product): array
    {
        return [
            [
                'question' => 'كيف تتم عملية الطلب والاستلام؟',
                'answer' => 'الأمر في غاية السهولة: املأ الاستمارة أسفل الصفحة، ثم يتم تجهيز طلبك فوراً واستلامه بكل أمان.'
            ],
            [
                'question' => 'كم تستغرق مدة الاستلام والتسليم؟',
                'answer' => $product->product_type === 'digital'
                    ? 'المنتجات الرقمية تصلك فوراً وبشكل آلي ومباشر على بريدك الإلكتروني بعد إتمام الدفع بنجاح.'
                    : 'التوصيل للمنتجات الملموسة يتم خلال 24 إلى 48 ساعة لمعظم ولايات الوطن مع متابعة دقيقة للشحنة.'
            ],
            [
                'question' => $product->product_type === 'digital' ? 'كيف أستلم الملف بعد الدفع؟' : 'هل يمكنني معاينة وفحص المنتج قبل الدفع؟',
                'answer' => $product->product_type === 'digital'
                    ? 'بمجرد تأكيد الدفع عبر البطاقة الذهبية/CIB أو التحويل البنكي، يظهر لك زر التحميل الفوري وتصلك نسخة برابط مباشر على بريدك.'
                    : 'نعم بالتأكيد وبكل شفافية! يمكنك فحص الطرد عند استلامه للتأكد التام من مطابقته ومحتواه وجودته قبل دفع المبلغ للموزع.'
            ],
            [
                'question' => 'ماذا لو واجهت أي مشكلة؟',
                'answer' => 'خدمة العملاء متوفرة دائماً لخدمتك مع ضمان الدعم الفني والاستبدال أو الاسترجاع وفق سياسة المتجر.'
            ]
        ];
    }
}
