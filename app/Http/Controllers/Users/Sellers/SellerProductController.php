<?php

namespace App\Http\Controllers\Users\Sellers;

use App\Http\Controllers\Controller;
use App\Jobs\Users\Sellers\SellerAttachProductMedia;
use App\Jobs\Users\Sellers\SellerReplaceProductDigitalFile;
use App\Models\Category;
use App\Models\Seller\SellerAttribute;
use App\Models\Seller\SellerOffers;
use App\Models\Seller\SellerProductAttributes;
use App\Models\Seller\SellerProductDiscounts;
use App\Models\Seller\SellerProductImages;
use App\Models\Seller\SellerProductReviews;
use App\Models\Seller\SellerProducts;
use App\Models\Seller\SellerProductVariations;
use App\Models\Seller\SellerProductVideos;
use App\Models\UserStoreCategory;
use App\Services\Users\Sellers\SellerProductOfferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SellerProductController extends Controller
{
    public function index()
    {
        $store_categories = UserStoreCategory::where('user_id', auth()->user()->id)->get();
        $categories_ids = [];
        foreach ($store_categories as $category) {
            $categories_ids[] = $category->category_id;
        }
        // get categories data in array
        $categories = [];
        foreach ($categories_ids as $id) {
            $categories[] = Category::find($id);
        }

        $seller_id = get_seller_data(auth()->user()->tenant_id)->id;
        $products = SellerProducts::orderBy('id', 'desc')->where('seller_id', $seller_id)->paginate(10);

        $productStats = [
            'total' => SellerProducts::where('seller_id', $seller_id)->count(),
            'active' => SellerProducts::where('seller_id', $seller_id)->where('status', 'active')->count(),
            'inactive' => SellerProducts::where('seller_id', $seller_id)->where('status', 'inactive')->count(),
            'digital' => SellerProducts::where('seller_id', $seller_id)->where('product_type', 'digital')->count(),
            'physical' => SellerProducts::where('seller_id', $seller_id)->where('product_type', 'physical')->count(),
            'out_of_stock' => SellerProducts::where('seller_id', $seller_id)->where('qty', '<=', 0)->count(),
            'categories' => count(array_filter($categories)),
        ];

        return view('users.sellers.products.index', compact('products', 'categories', 'productStats'));
    }

    // create
    public function create(Request $request)
    {
        // التحقق من حق المورد في إضافة منتج جديد
        $plan = get_seller_data(auth()->user()->tenant_id)->plan_subscription->plan_id;
        if ($plan == 1) {
            $products = SellerProducts::where('seller_id', get_seller_data(auth()->user()->tenant_id)->id)->count();
            if ($products >= 12) {
                return response()->json([
                    'status' => 'max_products_limit',
                    'title' => 'الحد الأقصى لإضافة المنتجات',
                    'message' => 'لا يمكنك اضافة اكثر من 12 منتجات',
                ]);
            }
        } elseif ($plan == 2) {
            $products = SellerProducts::where('seller_id', get_seller_data(auth()->user()->tenant_id)->id)->count();
            if ($products >= 100) {
                return response()->json([
                    'status' => 'max_products_limit',
                    'title' => 'الحد الأقصى لإضافة المنتجات',
                    'message' => 'لا يمكنك اضافة اكثر من 100 منتجات',
                ]);
            }
        }
        // القواعد الأساسية
        $rules = [
            'add_product_name' => 'required|string|min:3',
            'add_product_category' => 'nullable',
            'add_product_price' => 'required|numeric|min:0',

            'add_product_min_qty' => 'required|integer|min:1',
            'add_product_short_description' => 'required|string',
            'add_product_description' => 'required|string',

            'add_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'add_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'add_product_sku.*' => 'required|string|min:3',
            'add_product_color.*' => 'required|string',
            'add_product_size.*' => 'required|string',
            'add_product_weight.*' => 'required|string',
            'add_product_variation_add_price.*' => 'required|numeric|min:0',
            'add_product_variation_stock.*' => 'required|integer|min:0',

            'add_discount_amount' => 'nullable|numeric|min:0',
            'add_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'add_discount_start_date' => 'nullable|date',
            'add_discount_end_date' => 'nullable|date|after_or_equal:add_discount_start_date',

            'add_offers' => 'nullable|array',
            'add_offers.*.title' => 'nullable|string|max:255',
            'add_offers.*.offer_type' => 'nullable|in:buy_x_get_y,gift,fixed_bundle,percentage,fixed',
            'add_offers.*.buy_qty' => 'nullable|integer|min:1',
            'add_offers.*.free_qty' => 'nullable|integer|min:0',
            'add_offers.*.gift_name' => 'nullable|string|max:255',
            'add_offers.*.bundle_price' => 'nullable|numeric|min:0',
            'add_offers.*.discount_value' => 'nullable|numeric|min:0',
            'add_offers.*.badge' => 'nullable|string|max:100',

            'add_attribute_value.*' => 'required|string',

            // الفيديوهات
            'video_url' => 'nullable|array',
            'video_url.*' => [
                'nullable',
                'string',
                'regex:/^(https?:\/\/)?(www\.)?((youtube\.com\/watch\?v=|youtu\.be\/)[\w-]{11}|vimeo\.com\/[0-9]+)$/',
            ],
        ];
        if ($request->add_product_type !== 'digital') {
            $rules['add_product_qty'] = 'required|integer|min:1';
            $rules['add_product_cost'] = 'required|numeric|min:0';
        } else {
            // للمنتج الرقمي
            // $rules['digital_temp_id'] = 'required|file|mimes:zip,pdf,mp4|max:51200'; // 50MB
        }
        // التحقق من صحة البيانات
        $validator = Validator::make($request->all(), $rules);
        // $validator = Validator::make($request->all(), [
        //     'add_product_name' => 'required|string|min:3',
        //     'add_product_category' => 'nullable',
        //     'add_product_cost' => 'required|numeric|min:0',
        //     'add_product_price' => 'required|numeric|min:0',
        //     'add_product_qty' => 'required|integer|min:1',
        //     'add_product_min_qty' => 'required|integer|min:1',
        //     'add_product_short_description' => 'required|string',
        //     'add_product_description' => 'required|string',
        //     'add_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        //     'add_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        //     'add_product_sku.*' => 'required|string|min:3',
        //     'add_product_color.*' => 'required|string',
        //     'add_product_size.*' => 'required|string',
        //     'add_product_weight.*' => 'required|string',
        //     'add_product_variation_add_price.*' => 'required|numeric|min:0',
        //     'add_product_variation_stock.*' => 'required|integer|min:0',
        //     'add_discount_amount' => 'nullable|numeric|min:0',
        //     'add_discount_percentage' => 'nullable|numeric|min:0|max:100',
        //     'add_discount_start_date' => 'nullable|date',
        //     'add_discount_end_date' => 'nullable|date|after_or_equal:add_discount_start_date',
        //     'add_attribute_value.*' => 'required|string',
        //     // ✅ التحقق من الفيديوهات
        //     'video_url' => 'nullable|array',
        //     'video_url.*' => [
        //         'nullable',
        //         'string',
        //         // ✅ regex للتحقق من روابط YouTube أو Vimeo
        //         'regex:/^(https?:\/\/)?(www\.)?((youtube\.com\/watch\?v=|youtu\.be\/)[\w-]{11}|vimeo\.com\/[0-9]+)$/',
        //     ],
        // ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction(); // بدء المعاملة لضمان سلامة الإدخالات

        try {
            // إنشاء المنتج
            $product = new SellerProducts();
            $product->seller_id = get_seller_data(auth()->user()->tenant_id)->id;
            if ($request->add_product_category != 'null') {
                $product->category_id = $request->add_product_category;
            }
            $product->name = $request->add_product_name;
            $product->slug = get_seller_store_name(auth()->user()->tenant_id).'-'.product_name_to_slug($request->add_product_name);
            $product->short_description = $request->add_product_short_description;
            $product->description = $request->add_product_description;
            $product->price = $request->add_product_price;
            if ($request->add_product_type == 'physical') {
                $product->cost = $request->add_product_cost;
            } else {
                $product->cost = 0;
            }
            $product->qty = $request->add_product_qty;
            // $product->minimum_order_qty = $request->add_product_min_qty;
            $product->minimum_order_qty = 1;
            $product->condition = $request->add_product_condition;
            $product->product_type = $request->add_product_type;
            if ($request->add_product_type == 'physical') {
                $product->free_shipping = $request->has('add_free_shipping') ? 'yes' : 'no';
            } else {
                $product->free_shipping = 'yes';
            }
            $product->status = $request->has('add_status') ? 'active' : 'inactive';
            $product->show_in_marketplace = $request->has('add_show_in_marketplace') ? 'yes' : 'no';
            $product->save();

            // رفع الملف
            if ($request->digital_temp_id) {
                SellerAttachProductMedia::dispatch(
                    $product,
                    [$request->digital_temp_id]
                );
            }
            // if ($request->add_product_type == 'digital') {
            // $path = $request->file('digital_temp_id')->store(get_seller_store_name(auth()->user()->tenant_id)."/products/{$product->id}/file", 'seller');
            // $url = Storage::disk('seller')->url('app/public/seller/'.$path);
            //     $product->file = $url;
            //     $product->update();
            // }

            // رفع الصورة الأساسية
            if ($request->hasFile('add_image')) {
                $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                $storeName = get_seller_store_name(auth()->user()->tenant_id);
                $upload = $mediaService->storeFile($request->file('add_image'), "{$storeName}/products/{$product->id}/images");
                $product->image = $upload['url'];
                $product->disk = $upload['disk'];
                $product->update();
            }

            // رفع الصور الإضافية
            if ($request->hasFile('add_images')) {
                $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                $storeName = get_seller_store_name(auth()->user()->tenant_id);
                $imagesData = [];
                foreach ($request->file('add_images') as $image) {
                    $upload = $mediaService->storeFile($image, "{$storeName}/products/{$product->id}/images");
                    $imagesData[] = [
                        'product_id' => $product->id,
                        'image_path' => $upload['url'],
                        'disk' => $upload['disk'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                SellerProductImages::insert($imagesData);
            }

            // تقييم المنتج
            SellerProductReviews::create([
                'product_id' => $product->id,
                'rating' => $request->add_product_review,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // إضافة السمات (Attributes)
            if ($request->has('add_attribute_value')) {
                $attributesData = [];
                foreach ($request->add_attribute_value as $index => $attribute) {
                    $attributesData[] = [
                        'product_id' => $product->id,
                        'attribute_id' => $request->add_porduct_attribute[$index] ?? null,
                        'value' => $attribute,
                        'additional_price' => $request->add_atrribute_add_price[$index] ?? 0,
                        'stock_quantity' => $request->add_attribute_stock_qty[$index] ?? 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                SellerProductAttributes::insert($attributesData);
            }

            // إضافة المتغيرات (Variations)
            if ($request->has('add_product_color')) {
                $variationsData = [];
                foreach ($request->add_product_color as $index => $color) {
                    $variationsData[] = [
                        'product_id' => $product->id,
                        'sku' => $request->add_product_sku[$index],
                        'color' => $color,
                        // 'size' => $request->add_product_size[$index],
                        // 'weight' => $request->add_product_weight[$index],
                        // 'additional_price' => $request->add_product_variation_add_price[$index],
                        'stock_quantity' => $request->add_product_variation_stock[$index],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                SellerProductVariations::insert($variationsData);
            }

            // إضافة الخصومات (Discounts)
            if ($request->filled('add_discount_amount') && $request->filled('add_discount_start_date') && $request->filled('add_discount_end_date')) {
                SellerProductDiscounts::updateOrCreate(
                    ['product_id' => $product->id],
                    [
                        'discount_amount' => $request->add_discount_amount,
                        'discount_percentage' => $request->add_discount_percentage,
                        'start_date' => $request->add_discount_start_date,
                        'end_date' => $request->add_discount_end_date,
                        'status' => $request->has('add_discount_status') ? 'active' : 'inactive',
                    ]
                );
            }

            // إضافة عروض الكميات والهدايا للمنتجات المادية
            if ($request->has('add_offers') && is_array($request->add_offers)) {
                app(SellerProductOfferService::class)->syncProductOffers($product, $request->add_offers);
            }

            // ✅ حفظ فيديوهات المنتج
            if ($request->has('videos')) {
                $videos = $request->videos;

                // عدد الفيديوهات المرسلة
                $count = count($videos['title'] ?? []);

                for ($i = 0; $i < $count; ++$i) {
                    $type = $videos['type'][$i] ?? 'youtube';
                    $title = $videos['title'][$i] ?? null;
                    $youtubeUrl = $videos['youtube_url'][$i] ?? null;
                    $description = $videos['description'][$i] ?? null;
                    $isActive = isset($videos['is_active'][$i]) ? 1 : 0;

                    $filePath = null;
                    $youtubeId = null;

                    // 🔹 إذا كان الفيديو من YouTube
                    if ($type === 'youtube' && !empty($youtubeUrl)) {
                        preg_match('/(youtu\.be\/|v=)([^&]+)/', $youtubeUrl, $matches);
                        $youtubeId = $matches[2] ?? null;
                    }

                    // 🔹 إذا كان الفيديو من vimeo
                    if ($type === 'vimeo' && !empty($youtubeUrl)) {
                        if (!function_exists('get_vimeo_id')) {
                            function get_vimeo_id(string $url): ?string
                            {
                                // Match both "vimeo.com/123456789" and "player.vimeo.com/video/123456789"
                                preg_match('/(?:vimeo\.com\/(?:video\/)?)([0-9]+)/', $youtubeUrl, $matches);

                                return $matches[1] ?? null;
                            }
                        }

                        $youtubeId = get_vimeo_id($youtubeUrl);
                    }

                    // 🔹 إذا كان الفيديو مرفوعًا
                    $fileDisk = 'seller';
                    if ($type === 'local' && isset($videos['file'][$i]) && $videos['file'][$i] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $videos['file'][$i];
                        if ($file->isValid()) {
                            $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                            $storeName = get_seller_store_name(auth()->user()->tenant_id);
                            $upload = $mediaService->storeFile($file, "{$storeName}/products/{$product->id}/videos");
                            $filePath = $upload['url'];
                            $fileDisk = $upload['disk'];
                        }
                    }

                    // ✅ حفظ السجل في قاعدة البيانات
                    $product->videos()->create([
                        'title' => $title,
                        'type' => $type,
                        'youtube_url' => $youtubeUrl,
                        'youtube_id' => $youtubeId,
                        'file_path' => $filePath,
                        'file_disk' => $fileDisk,
                        'description' => $description,
                        'is_active' => $isActive,
                        'sort_order' => $i,
                    ]);
                }
            }

            DB::commit(); // حفظ جميع العمليات

            return response()->json([
                'status' => 'success',
                'message' => 'تمت إضافة المنتج بنجاح',
                'product_id' => $product->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack(); // التراجع عن جميع العمليات في حالة حدوث خطأ

            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حفظ المنتج',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // edit
    public function edit($product_id)
    {
        $product = SellerProducts::find($product_id);
        if (!$product) {
            return response()->json(['status' => '404', 'message' => 'Product not found'], 404);
        }

        $digital_file_info = null;
        if ($product->product_type === 'digital') {
            $has_file = false;
            $file_name = null;
            $file_size = null;
            $file_ext = null;
            $file_exists = false;
            $file_disk_name = null;
            $download_url = null;

            if (!empty($product->file)) {
                $has_file = true;
                $file_name = basename($product->file);
                $file_ext = strtolower(pathinfo($product->file, PATHINFO_EXTENSION));

                $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                $cleanPath = $mediaService->extractRelativePath($product->file);
                $r2Prefixed = $mediaService->prefixR2Path($cleanPath);
                $bytes = null;

                // 1. Check Cloudflare R2 disk (both prefixed with 'seller/' and raw fallback)
                try {
                    if (Storage::disk('r2')->exists($r2Prefixed)) {
                        $file_exists = true;
                        $bytes = Storage::disk('r2')->size($r2Prefixed);
                        $file_disk_name = 'Cloudflare R2';
                    } elseif (Storage::disk('r2')->exists($cleanPath)) {
                        $file_exists = true;
                        $bytes = Storage::disk('r2')->size($cleanPath);
                        $file_disk_name = 'Cloudflare R2';
                    }
                } catch (\Throwable $e) {
                    \Log::warning("Failed checking R2 digital file for product {$product->id}: ".$e->getMessage());
                }

                // 2. Check local 'seller' disk fallback
                if (!$file_exists) {
                    try {
                        if (Storage::disk('seller')->exists($cleanPath)) {
                            $file_exists = true;
                            $bytes = Storage::disk('seller')->size($cleanPath);
                            $file_disk_name = 'سيرفر محلي';
                        }
                    } catch (\Throwable $e) {
                        // ignore
                    }
                }

                if ($file_exists && $bytes !== null) {
                    if ($bytes >= 1048576) {
                        $file_size = number_format($bytes / 1048576, 2).' MB';
                    } elseif ($bytes >= 1024) {
                        $file_size = number_format($bytes / 1024, 2).' KB';
                    } else {
                        $file_size = $bytes.' Bytes';
                    }
                    $download_url = route('seller.product.download_test', $product->id);
                }
            }

            $digital_file_info = [
                'has_file' => $has_file,
                'file_exists' => $file_exists,
                'file_name' => $file_name,
                'file_size' => $file_size,
                'file_ext' => $file_ext,
                'file_disk' => $file_disk_name,
                'download_url' => $download_url,
            ];
        }

        $product_images = SellerProductImages::where('product_id', $product_id)->get();
        $product_variations = SellerProductVariations::where('product_id', $product_id)->get();
        $product_discount = SellerProductDiscounts::where('product_id', $product_id)->first();
        $product_attributes = SellerProductAttributes::where('product_id', $product_id)->get();
        $product_offers = $product->offers()->orderBy('sort_order')->orderBy('seller_offers.id')->get();
        $product_review = SellerProductReviews::where('product_id', $product_id)->first();
        $seller_attributes = SellerAttribute::all();

        return response()->json([
            'status' => '200',
            'product' => $product,
            'digital_file_info' => $digital_file_info,
            'product_images' => $product_images,
            'product_variations' => $product_variations,
            'product_discount' => $product_discount,
            'product_attributes' => $product_attributes,
            'product_offers' => $product_offers,
            'seller_attributes' => $seller_attributes,
            'product_review' => $product_review,
            'product_videos' => $product->videos,
        ]);
    }

    // download test file for seller
    public function downloadTestFile($id)
    {
        $seller_id = get_seller_data(auth()->user()->tenant_id)->id;
        $product = SellerProducts::where('id', $id)->where('seller_id', $seller_id)->firstOrFail();

        if (!$product->file) {
            abort(404, 'لا يوجد ملف رقمي مرفق بهذا المنتج');
        }

        $mediaService = app(\App\Services\Seller\SellerMediaService::class);
        $download = $mediaService->downloadDigitalFile($product->file, basename($product->file));

        if ($download) {
            return $download;
        }

        abort(404, 'الملف غير موجود في خادم التخزين، يرجى إعادة رفع الملف');
    }

    public function update(Request $request, $product_id)
    {
        // return response()->json([
        //     'status' => '200',
        //     'product_id' => $product_id,
        //     'request' => $request->all(),
        // ]);
        // if (!function_exists('getYoutubeVideoId')) {

        // }
        // القواعد الأساسية
        $rules = [
            'product_name' => 'required|string|min:3',
            'product_category' => 'nullable',
            'product_price' => 'required|numeric|min:0',

            'product_min_qty' => 'required|integer|min:1',
            'product_short_description' => 'required|string',
            'product_description' => 'required|string',

            'product_sku.*' => 'required|string|min:3',
            'product_color.*' => 'required|string',
            'product_size.*' => 'required|string',
            'product_weight.*' => 'required|string',
            'product_variation_add_price.*' => 'required|numeric|min:0',
            'product_variation_stock.*' => 'required|integer|min:0',

            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_start_date' => 'nullable|date',
            'discount_end_date' => 'nullable|date|after_or_equal:add_discount_start_date',

            'offers' => 'nullable|array',
            'offers.*.title' => 'nullable|string|max:255',
            'offers.*.offer_type' => 'nullable|in:buy_x_get_y,gift,fixed_bundle,percentage,fixed',
            'offers.*.buy_qty' => 'nullable|integer|min:1',
            'offers.*.free_qty' => 'nullable|integer|min:0',
            'offers.*.gift_name' => 'nullable|string|max:255',
            'offers.*.bundle_price' => 'nullable|numeric|min:0',
            'offers.*.discount_value' => 'nullable|numeric|min:0',
            'offers.*.badge' => 'nullable|string|max:100',

            'attribute_value.*' => 'required|string',

            // الفيديوهات
            'video_url' => 'nullable|array',
            'video_url.*' => [
                'nullable',
                'string',
                'regex:/^(https?:\/\/)?(www\.)?((youtube\.com\/watch\?v=|youtu\.be\/)[\w-]{11}|vimeo\.com\/[0-9]+)$/',
            ],
        ];
        if ($request->product_type !== 'digital') {
            $rules['product_qty'] = 'required|integer|min:1';
            $rules['product_cost'] = 'required|numeric|min:0';
        } else {
            // للمنتج الرقمي
            // $rules['digital_file'] = 'required|file|mimes:zip,pdf,mp4|max:51200'; // 50MB
        }

        // التحقق من صحة البيانات
        $validator = Validator::make($request->all(), $rules);
        // $validator = Validator::make($request->all(), [
        //     'product_name' => 'required|string|min:3',
        //     'product_category' => 'required|integer',
        //     'product_cost' => 'required|numeric|min:0',
        //     'product_price' => 'required|numeric|min:0',
        //     'product_qty' => 'required|integer|min:1',
        //     'product_min_qty' => 'required|integer|min:1',
        //     'product_short_description' => 'required|string',
        //     'product_description' => 'required|string',
        //     'discount_amount' => 'nullable|numeric|min:0',
        //     'discount_percentage' => 'nullable|numeric|min:0|max:100',
        //     'discount_start_date' => 'nullable|date',
        //     'discount_end_date' => 'nullable|date|after_or_equal:discount_start_date',
        // ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction(); // بدء المعاملة لضمان سلامة الإدخالات

        // return response()->json([
        //     'status' => 'error',
        //     'errors' => $request->all(),
        // ]);

        try {
            $product = SellerProducts::findOrFail($product_id);
            if ($request->add_product_category != 'null') {
                $product->category_id = $request->product_category;
            } else {
                $product->category_id = null;
            }
            $product->name = $request->product_name;
            $product->slug = get_seller_store_name(auth()->user()->tenant_id).'-'.product_name_to_slug($request->product_name);
            $product->short_description = $request->product_short_description;
            $product->description = $request->product_description;
            $product->price = $request->product_price;
            if ($request->product_type == 'physical') {
                $product->cost = $request->product_cost;
            } else {
                $product->cost = 0;
            }
            // $product->cost = $request->product_cost;
            $product->qty = $request->product_qty;
            $product->minimum_order_qty = $request->product_min_qty;
            $product->condition = $request->product_condition;
            if ($request->product_type == 'physical') {
                $product->free_shipping = $request->has('free_shipping') ? 'yes' : 'no';
            } else {
                $product->free_shipping = 'yes';
            }
            $product->product_type = $request->product_type;
            // $product->free_shipping = $request->has('free_shipping') ? 'yes' : 'no';
            $product->status = $request->has('status') ? 'active' : 'inactive';
            $product->show_in_marketplace = $request->has('show_in_marketplace') ? 'yes' : 'no';

            // رفع الملف
            if ($request->digital_temp_id) {
                SellerReplaceProductDigitalFile::dispatch(
                    $product->id,
                    $request->digital_temp_id
                );
            }
            // if ($request->hasFile('digital_file')) {
            //     // delete old image
            //     $url = explode('storage/app/public/seller/', $product->file);
            //     if (count($url) >= 2) {
            //         $filePath = $url[1];
            //         if (Storage::disk('seller')->exists($filePath)) {
            //             Storage::disk('seller')->delete($filePath);
            //         }
            //     }

            //     $path = $request->file('digital_file')->store(get_seller_store_name(auth()->user()->tenant_id).'/products/'.$product_id.'/file', 'seller'); // التخزين في قرص المستأجر
            //     $url = Storage::disk('seller')->url('app/public/seller/'.$path); // رابط الصورة
            //     $product->file = $url;
            // }

            // رفع الصورة إلى نطاق المستأجر
            if ($request->hasFile('image')) {
                $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                if ($product->image) {
                    $mediaService->deleteFile($product->image, $product->disk ?? null);
                }

                $storeName = get_seller_store_name(auth()->user()->tenant_id);
                $upload = $mediaService->storeFile($request->file('image'), "{$storeName}/products/{$product_id}/images");
                $product->image = $upload['url'];
                $product->disk = $upload['disk'];
            }

            // رفع الصور
            $imageUrls = [];
            if ($request->hasFile('images')) {
                $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                $storeName = get_seller_store_name(auth()->user()->tenant_id);
                foreach ($request->file('images') as $image) {
                    $upload = $mediaService->storeFile($image, "{$storeName}/products/{$product_id}/images");
                    $imageUrls[] = $upload['url'];
                    // insert into product images table
                    $p_image = new SellerProductImages();
                    $p_image->product_id = $product_id;
                    $p_image->image_path = $upload['url'];
                    $p_image->disk = $upload['disk'];
                    $p_image->save();
                }
            }

            // تقييم المنتج
            $product_review = SellerProductReviews::where('product_id', $product_id)->first();
            if ($product_review) {
                $product_review->rating = $request->product_review;
                $product_review->update();
            } else {
                // تقييم المنتج
                SellerProductReviews::create([
                    'product_id' => $product->id,
                    'rating' => $request->product_review,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // تحديث أو إضافة الخصومات (Discounts)
            if ($request->filled('discount_amount') && $request->filled('discount_start_date') && $request->filled('discount_end_date')) {
                SellerProductDiscounts::updateOrCreate(
                    ['product_id' => $product_id],
                    [
                        'discount_amount' => $request->discount_amount,
                        'discount_percentage' => $request->discount_percentage,
                        'start_date' => $request->discount_start_date,
                        'end_date' => $request->discount_end_date,
                        'status' => $request->has('discount_status') ? 'active' : 'inactive',
                    ]
                );
            }

            // -------------------start----------------------
            /*
|----------------------------------------------------------------------
| 1) Product Videos (تحديث / إضافة / حذف)
|----------------------------------------------------------------------
*/

            // 1️⃣ جلب IDs الفيديوهات الموجودة في الفورم (إن وُجدت)
            $existingVideoIds = $request->update_videos_id ?? [];

            // 2️⃣ حذف الفيديوهات التي تم حذفها من الفورم
            SellerProductVideos::where('product_id', $product->id)
                ->whereNotIn('id', $existingVideoIds)
                ->delete();

            // 3️⃣ تحديث الفيديوهات الموجودة
            if ($request->has('update_videos_id')) {
                foreach ($request->update_videos_id as $i => $videoId) {
                    $video = SellerProductVideos::find($videoId);
                    if ($video) {
                        $type = $request->update_videos['type'][$i];
                        $isActive = isset($request->update_videos['is_active'][$i]) ? 1 : 0;

                        $updateData = [
                            'title' => $request->update_videos['title'][$i],
                            'type' => $type,
                            'description' => $request->update_videos['description'][$i],
                            'is_active' => $isActive,
                        ];

                        if ($type === 'youtube' || $type === 'vimeo') {
                            $updateData['youtube_url'] = $request->update_videos['youtube_url'][$i];
                            if ($type === 'youtube') {
                                $updateData['youtube_id'] = getYoutubeVideoId($request->update_videos['youtube_url'][$i]);
                            } elseif ($type === 'vimeo') {
                                $updateData['youtube_id'] = get_vimeo_id($request->update_videos['youtube_url'][$i]);
                            }
                            $updateData['file_path'] = null;
                        } elseif ($type === 'local' && isset($request->update_videos['file'][$i])) {
                            // حذف الملف القديم إن وُجد
                            $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                            if ($video->file_path) {
                                $mediaService->deleteFile($video->file_path, $video->file_disk ?? null);
                            }

                            // رفع الملف الجديد
                            $storeName = get_seller_store_name(auth()->user()->tenant_id);
                            $upload = $mediaService->storeFile($request->update_videos['file'][$i], "{$storeName}/products/{$product->id}/videos");
                            $updateData['file_path'] = $upload['url'];
                            $updateData['file_disk'] = $upload['disk'];
                            $updateData['youtube_url'] = null;
                            $updateData['youtube_id'] = null;
                        }

                        $video->update($updateData);
                    }
                }
            }

            // 4️⃣ إضافة فيديوهات جديدة
            if ($request->has('videos')) {
                $mediaService = app(\App\Services\Seller\SellerMediaService::class);
                foreach ($request->videos['type'] as $i => $type) {
                    $isActive = isset($request->videos['is_active'][$i]) ? 1 : 0;

                    $data = [
                        'product_id' => $product->id,
                        'title' => $request->videos['title'][$i],
                        'type' => $type,
                        'description' => $request->videos['description'][$i],
                        'is_active' => $isActive,
                    ];

                    if ($type === 'youtube' || $type === 'vimeo') {
                        $data['youtube_url'] = $request->videos['youtube_url'][$i];
                        if ($type === 'youtube') {
                            $data['youtube_id'] = getYoutubeVideoId($request->videos['youtube_url'][$i]);
                        } elseif ($type === 'vimeo') {
                            $data['youtube_id'] = get_vimeo_id($request->videos['youtube_url'][$i]);
                        }
                    } elseif ($type === 'local' && isset($request->videos['file'][$i])) {
                        $storeName = get_seller_store_name(auth()->user()->tenant_id);
                        $upload = $mediaService->storeFile($request->videos['file'][$i], "{$storeName}/products/{$product->id}/videos");
                        $data['file_path'] = $upload['url'];
                        $data['file_disk'] = $upload['disk'];
                    }

                    SellerProductVideos::create($data);
                }
            }

            /*
                   |--------------------------------------------------------------------------
                   | 1) Product Attributes (تحديث / إضافة / حذف)
                   |--------------------------------------------------------------------------
                   */

            // جلب IDs المرسلة من الفورم
            $existingAttrIds = $request->update_attribute_id ?? [];

            // حذف أي Attribute لم يتم إرساله (يعني المستخدم حذفه من الفورم)
            SellerProductAttributes::where('product_id', $product->id)
                ->whereNotIn('id', $existingAttrIds)
                ->delete();

            // تحديث Attributes الموجودة
            if ($request->has('update_attribute_id')) {
                foreach ($request->update_attribute_id as $i => $attrId) {
                    $attribute = SellerProductAttributes::find($attrId);
                    if ($attribute) {
                        $attribute->update([
                            'attribute_id' => $request->update_product_attribute[$i],
                            'value' => $request->update_attribute_value[$i],
                            'additional_price' => $request->update_attribute_add_price[$i],
                            'stock_quantity' => $request->update_attribute_stock_qty[$i],
                        ]);
                    }
                }
            }

            // إضافة Attributes جديدة
            if ($request->has('porduct_attribute')) {
                foreach ($request->porduct_attribute as $i => $attr) {
                    SellerProductAttributes::create([
                        'product_id' => $product->id,
                        'attribute_id' => $attr,
                        'value' => $request->attribute_value[$i],
                        'additional_price' => $request->atrribute_add_price[$i],
                        'stock_quantity' => $request->attribute_stock_qty[$i],
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 2) Product Variations (تحديث / إضافة / حذف)
            |--------------------------------------------------------------------------
            */

            // جلب IDs المرسلة من الفورم
            $existingVarIds = $request->update_varition_id ?? [];

            // حذف أي Variation لم يتم إرساله (يعني المستخدم حذفه من الفورم)
            SellerProductVariations::where('product_id', $product->id)
                ->whereNotIn('id', $existingVarIds)
                ->delete();

            // تحديث Variations الموجودة
            if ($request->has('update_varition_id')) {
                foreach ($request->update_varition_id as $i => $varId) {
                    $variation = SellerProductVariations::find($varId);
                    if ($variation) {
                        $variation->update([
                            'sku' => $request->update_product_sku[$i],
                            'color' => $request->update_product_color[$i],
                            'stock_quantity' => $request->update_product_variation_stock[$i],
                        ]);
                    }
                }
            }

            // إضافة Variations جديدة
            if ($request->has('product_sku')) {
                foreach ($request->product_sku as $i => $sku) {
                    // شرط احترازي: لا تسمح بـ Duplicate SKU
                    if (!SellerProductVariations::where('sku', $sku)->where('product_id', $product->id)->exists()) {
                        SellerProductVariations::insert([
                            'product_id' => $product->id,
                            'sku' => $sku,
                            'color' => $request->product_color[$i],
                            'stock_quantity' => $request->product_variation_stock[$i],
                        ]);
                    }
                }
            }
            // --------------------end---------------------

            // معالجة الخصومات (Discounts) - إضافة أو تحديث أو حذف
            if ($request->filled('discount_amount') && $request->filled('discount_start_date') && $request->filled('discount_end_date')) {
                SellerProductDiscounts::updateOrCreate(
                    ['product_id' => $product->id],
                    [
                        'discount_amount' => $request->discount_amount,
                        'discount_percentage' => $request->discount_percentage,
                        'start_date' => $request->discount_start_date,
                        'end_date' => $request->discount_end_date,
                        'status' => $request->has('discount_status') ? 'active' : 'inactive',
                        'updated_at' => now(),
                    ]
                );
            } else {
                // حذف الخصم إذا لم يتم تقديم بيانات الخصم
                SellerProductDiscounts::where('product_id', $product->id)->delete();
            }

            // مزامنة عروض الكميات والهدايا للمنتج المادي
            $offersPayload = ($request->product_type === 'physical' && is_array($request->offers))
                ? $request->offers
                : [];
            app(SellerProductOfferService::class)->syncProductOffers($product, $offersPayload);

            // end test

            $product->save();
            DB::commit(); // حفظ جميع العمليات

            return response()->json([
                'status' => 'success',
                'message' => 'تم تحديث المنتج بنجاح',
                'product_id' => $product->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack(); // التراجع عن جميع العمليات في حالة حدوث خطأ

            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث المنتج',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // delete product
    public function delete($id)
    {
        $product = SellerProducts::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود أو تم حذفه مسبقاً',
            ], 404);
        }

        // Verify seller ownership if seller is authenticated
        if (auth()->check() && auth()->user()->tenant_id) {
            $seller = get_seller_data(auth()->user()->tenant_id);
            if ($seller && (int) $product->seller_id !== (int) $seller->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بحذف هذا المنتج',
                ], 403);
            }
        }

        try {
            $mediaService = app(\App\Services\Seller\SellerMediaService::class);

            // 1. Delete main image
            if (!empty($product->image)) {
                $mediaService->deleteFile($product->image, $product->disk ?? null);
            }

            // 2. Delete digital product file
            if (!empty($product->file)) {
                $mediaService->deleteFile($product->file, $product->file_disk ?? null);
            }

            // 3. Delete gallery images
            $galleryImages = SellerProductImages::where('product_id', $product->id)->get();
            foreach ($galleryImages as $img) {
                if (!empty($img->image_path)) {
                    $mediaService->deleteFile($img->image_path, $img->disk ?? null);
                }
                $img->delete();
            }

            // 4. Delete local videos
            $videos = SellerProductVideos::where('product_id', $product->id)->get();
            foreach ($videos as $video) {
                if ($video->type === 'local' && !empty($video->file_path)) {
                    $mediaService->deleteFile($video->file_path, $video->file_disk ?? null);
                }
                $video->delete();
            }

            // 5. Delete entire product directory from R2 & local disks
            $store_name = get_seller_store_name(get_tenant_id_from_seller($product->seller_id));
            if (!empty($store_name)) {
                $folderPath = $store_name.'/products/'.$product->id;
                $mediaService->deleteDirectory($folderPath);
            }

            // 6. Delete variations, discounts, attributes, reviews, offers
            $linkedOfferIds = $product->offers()->pluck('seller_offers.id')->all();
            $product->offers()->detach();
            app(SellerProductOfferService::class)->deleteOrphanedOffers($linkedOfferIds, (int) $product->seller_id);
            SellerProductVariations::where('product_id', $product->id)->delete();
            SellerProductDiscounts::where('product_id', $product->id)->delete();
            SellerProductAttributes::where('product_id', $product->id)->delete();
            SellerProductReviews::where('product_id', $product->id)->delete();

            // 7. Delete product from database
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج وكافة ملفاته بنجاح',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف المنتج: '.$e->getMessage(),
            ], 500);
        }
    }

    // bulk delete products
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:seller_products,id',
        ]);

        $sellerId = get_seller_data(auth()->user()->tenant_id)->id;
        $products = SellerProducts::whereIn('id', $request->ids)->where('seller_id', $sellerId)->get();

        $mediaService = app(\App\Services\Seller\SellerMediaService::class);
        foreach ($products as $product) {
            // Delete main image
            if (!empty($product->image)) {
                $mediaService->deleteFile($product->image, $product->disk ?? null);
            }

            // Delete digital file
            if (!empty($product->file)) {
                $mediaService->deleteFile($product->file, $product->file_disk ?? null);
            }

            // Delete gallery images
            $galleryImages = SellerProductImages::where('product_id', $product->id)->get();
            foreach ($galleryImages as $img) {
                if (!empty($img->image_path)) {
                    $mediaService->deleteFile($img->image_path, $img->disk ?? null);
                }
                $img->delete();
            }

            // Delete local videos
            $videos = SellerProductVideos::where('product_id', $product->id)->get();
            foreach ($videos as $video) {
                if ($video->type === 'local' && !empty($video->file_path)) {
                    $mediaService->deleteFile($video->file_path, $video->file_disk ?? null);
                }
                $video->delete();
            }

            // Delete product directory
            $store_name = get_seller_store_name(get_tenant_id_from_seller($product->seller_id));
            if (!empty($store_name)) {
                $folderPath = $store_name.'/products/'.$product->id;
                $mediaService->deleteDirectory($folderPath);
            }

            // Delete relations
            $linkedOfferIds = $product->offers()->pluck('seller_offers.id')->all();
            $product->offers()->detach();
            app(SellerProductOfferService::class)->deleteOrphanedOffers($linkedOfferIds, (int) $product->seller_id);
            SellerProductVariations::where('product_id', $product->id)->delete();
            SellerProductDiscounts::where('product_id', $product->id)->delete();
            SellerProductAttributes::where('product_id', $product->id)->delete();
            SellerProductReviews::where('product_id', $product->id)->delete();

            $product->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتجات المحددة وكافة ملفاتها بنجاح',
        ]);
    }

    // function delete_product_image()
    public function delete_product_image($id)
    {
        // get image from database
        $image = SellerProductImages::find($id);
        if ($image != null) {
            $product_id = $image->product_id;
            $mediaService = app(\App\Services\Seller\SellerMediaService::class);
            $mediaService->deleteFile($image->image_path, $image->disk ?? null);

            $image->delete();
            $product_images = SellerProductImages::where('product_id', $product_id)->get();

            return response()->json([
                'status' => 'success',
                'product_images' => $product_images,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'image not found',
            ], 400);
        }
    }

    // function delete_product_video()
    public function delete_product_video($id)
    {
        // get video from database
        $video = SellerProductVideos::find($id);
        if ($video != null) {
            $product_id = $video->product_id;
            $mediaService = app(\App\Services\Seller\SellerMediaService::class);
            $mediaService->deleteFile($video->file_path, $video->file_disk ?? null);

            $video->delete();
            $product_videos = SellerProductVideos::where('product_id', $product_id)->get();

            return response()->json([
                'status' => 'success',
                'product_videos' => $product_videos,
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'video not found',
            ], 400);
        }
    }

    // function delete_product_variation
    public function delete_product_variation($id)
    {
        $product_variation = SellerProductVariations::findOrfail($id);
        $product_id = $product_variation->product_id;
        $product_variation->delete();
        $product_variations = SellerProductVariations::where('product_id', $product_id)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'variation deleted successfully',
            'product_variations' => $product_variations,
        ]);
    }

    // function delete_product_discount
    public function delete_product_discount($id)
    {
        $product_discount = SellerProductDiscounts::findOrfail($id);
        $product_discount->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'discount deleted successfully',
        ]);
    }

    // function delete_product_offer
    public function delete_product_offer($id)
    {
        $seller_id = get_seller_data(auth()->user()->tenant_id)->id;
        $offer = SellerOffers::where('id', $id)->where('seller_id', $seller_id)->firstOrFail();
        $offer->products()->detach();
        $offer->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'offer deleted successfully',
        ]);
    }

    // function delete_product_attribute
    public function delete_product_attribute($id)
    {
        $product_attribute = SellerProductAttributes::findOrfail($id);
        $product_attribute->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'attribute deleted successfully',
        ]);
    }

    // /filter products
    public function filterProducts(Request $request)
    {
        $query = SellerProducts::query();

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('description', 'like', '%'.$request->search.'%');
        }

        $products = $query->where('seller_id', get_seller_data(auth()->user()->tenant_id)->id)->get();

        return view('users.sellers.components.content.products.partials.product_table', compact('products'))->render();
    }

    // get_json_data
    public function get_json_data($id)
    {
        $product = SellerProducts::findOrfail($id);

        return response()->json([
            'status' => 'success',
            'data' => $product,
        ]);
    }
}
