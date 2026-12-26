<?php

use App\Models\Seller\SellerProductVariations;

// function to check if seller store exists (returns true if available, false if taken or invalid)
function seller_exists($store_name)
{
    if (empty($store_name) || !is_string($store_name) || trim($store_name) === '') {
        return false;
    }

    // find the store
    $store = App\Models\Tenant::find($store_name);
    return $store === null;
}
// get tenant id from seller id
function get_tenant_id_from_seller($seller_id)
{
    $seller = App\Models\Seller\Seller::findOrfail($seller_id);

    return $seller->tenant_id;
}
// get seller store name
function get_seller_store_name($tenant_id)
{
    $store_name = explode('.', $tenant_id);

    return $store_name[0];
}
// get seller status
function get_seller_status($tenant_id)
{
    $seller = App\Models\Seller\Seller::where('tenant_id', $tenant_id)->first();

    return $seller->status;
}
// get seller data
function get_seller_data($tenant_id)
{
    $seller = App\Models\Seller\Seller::where('tenant_id', $tenant_id)->first();

    return $seller;
}
// get seller data from id
function get_seller_data_from_id($id)
{
    $seller = App\Models\Seller\Seller::findOrFail($id);

    return $seller;
}
// get seller plan data
function get_seller_plan_data($plan_id)
{
    $plan = App\Models\Seller\SellerPlan::where('id', $plan_id)->first();

    return $plan;
}
// has seller settings
function has_seller_settings($tenant_id)
{
    $user = App\Models\User::where('tenant_id', $tenant_id)->first();
    $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->first();
    if ($setting !== null) {
        return true;
    } else {
        return false;
    }
}
// create default seller store settings
function create_seller_store_settings($user, $request)
{
    // $user: array:8 [▼
    // "name" => "Henemi amine"
    // "tenant_id" => "saoura"
    // "email" => "minou.bakho@yahoo.com"
    // "password" => "$2y$12$BGo5I.Zf9VWA9QYNOxMDJO7XBRSrEGVu3PNNhjJgnPEl3S4m8JRza"
    // "phone" => "0661752052"
    // "updated_at" => "2024-12-29 12:11:01"
    // "created_at" => "2024-12-29 12:11:01"
    // "id" => 2

    // $request: array:10 [▼
    // "_token" => "lezb7WBsmR7KyFgdBwIJdRp3GLqr8W8vIYNfxxeG"
    // "type" => "seller"
    // "plan" => "المجانية"
    // "full_name" => "Henemi amine"
    // "email" => "minou.bakho@yahoo.com"
    // "phone" => "0661752052"
    // "store_name" => "saoura"
    // "password" => "MINOU1984"
    // "password_confirmation" => "MINOU1984"
    // "terms" => "on"
    $setting = new App\Models\UserStoreSetting();
    // add store name
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_name',
        'value' => $request->store_name,
        'type' => 'string',
        'description' => 'إسم المتجر',
        'status' => 'active',
    ]);
    // add store description
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_description',
        'value' => 'تكلم عن نشاطك التجاري',
        'type' => 'string',
        'description' => 'وصف المتجر',
        'status' => 'active',
    ]);
    // add store email
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_email',
        'value' => $request->email,
        'type' => 'string',
        'description' => 'البريد الإلكتروني للمتجر',
        'status' => 'active',
    ]);
    // add store address
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_address',
        'value' => 'عنوان متجرك',
        'type' => 'string',
        'description' => 'عنوان المتجر',
        'status' => 'active',
    ]);
    // add store phone
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_phone',
        'value' => '0660000000',
        'type' => 'string',
        'description' => 'رقم المتجر',
        'status' => 'active',
    ]);
    // add store logo
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_logo',
        'value' => '/asset/v1/users/store/img/logo/store.png',
        'type' => 'string',
        'description' => 'لوجو المتجر',
        'status' => 'active',
    ]);
    // add store language
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_language',
        'value' => 'ar',
        'type' => 'string',
        'description' => 'لغة المتجر',
        'status' => 'active',
    ]);
    // add store currency
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_currency',
        'value' => 'DZD',
        'type' => 'string',
        'description' => 'عملة المتجر',
        'status' => 'active',
    ]);
    // add store theme
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_theme',
        'value' => '{"primarycolor":"#343035","bodytextcolor":"#000000", "footertextcolor":"#ffffff"}',
        'type' => 'json',
        'description' => 'تصميم المتجر',
        'status' => 'active',
    ]);
    // add store favicon
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_favicon',
        'value' => '/asset/v1/users/store/img/logo/store.png',
        'type' => 'string',
        'description' => 'لوجو المتجر',
        'status' => 'active',
    ]);
    // add store facebook
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_facebook',
        'value' => 'https://www.facebook.com',
        'type' => 'string',
        'description' => 'صفحة فيسبوك المتجر',
        'status' => 'active',
    ]);
    // add store telegram
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_telegram',
        'value' => 'https://www.telegram.com',
        'type' => 'string',
        'description' => 'صفحة تيليجرام المتجر',
        'status' => 'active',
    ]);
    // add store tiktok
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_tiktok',
        'value' => 'https://www.tiktok.com',
        'type' => 'string',
        'description' => 'صفحة تيك توك المتجر',
        'status' => 'active',
    ]);
    // add store twitter
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_twitter',
        'value' => 'https://www.twitter.com',
        'type' => 'string',
        'description' => 'صفحة تويتر المتجر',
        'status' => 'active',
    ]);
    // add store instagram
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_instagram',
        'value' => 'https://www.instagram.com',
        'type' => 'string',
        'description' => 'صفحة انستقرام المتجر',
        'status' => 'active',
    ]);
    // add store youtube
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_youtube',
        'value' => 'https://www.youtube.com',
        'type' => 'string',
        'description' => 'صفحة يوتيوب المتجر',
        'status' => 'active',
    ]);
    // add copyright
    $setting->create([
        'user_id' => $user->id,
        'key' => 'copyright',
        'value' => get_platform_name(),
        'type' => 'string',
        'description' => 'حقوق النشر',
        'status' => 'active',
    ]);
    // create payment_methods
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_payment_methods',
        'value' => '{"Cash":{"name":"Cash","status":"active"},"Chargily_Pay":{"name":"ChargilyPay","status":"inactive"},"Ccp":{"name":"Ccp","status":"inactive"},"BaridiMob":{"name":"BaridiMob","status":"inactive"}}',
        'type' => 'json',
        'description' => 'طرق الدفع المتاحة للمتجر',
        'status' => 'active',
    ]);
    // add store welcome message
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_welcome_message',
        'value' => 'مرحبا بكم في متجرنا',
        'type' => 'string',
        'description' => 'رسالة الترحيب للمتجر',
        'status' => 'active',
    ]);
    // add store section welcome visibility
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_section_welcome_visibility',
        'value' => 'true',
        'type' => 'string',
        'description' => 'اظهار رسالة الترحيب للمتجر',
        'status' => 'active',
    ]);
    // add store section silder visibility
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_section_slider_visibility',
        'value' => 'true',
        'type' => 'string',
        'description' => 'اظهار السلايدر للمتجر',
        'status' => 'active',
    ]);
    // add store section categories visibility
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_section_categories_visibility',
        'value' => 'true',
        'type' => 'string',
        'description' => 'اظهار الفئات للمتجر',
        'status' => 'active',
    ]);
    // add store section faqs visibility
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_section_faqs_visibility',
        'value' => 'true',
        'type' => 'string',
        'description' => 'اظهار الاسئلة الشائعة للمتجر',
        'status' => 'active',
    ]);
    // add store form settings
    $setting->create([
        'user_id' => $user->id,
        'key' => 'store_order_form_settings',
        'value' => '{"form_title":"إملأ الإستمارة في الأسفل لتقديم طلبك","lable_customer_name":"الإسم الكامل","input_placeholder_customer_name":"ادخل الاسم الكامل","customer_name_required":"true","lable_customer_phone":"رقم الهاتف","input_placeholder_customer_phone":"ادخل رقم الهاتف","customer_phone_required":"true","lable_customer_email":"البريد الالكتروني","input_placeholder_customer_email":"ادخل البريد الالكتروني","customer_email_required":"true","lable_customer_address":"العنوان","input_placeholder_customer_address":"الحي، الشارع، رقم المنزل","customer_address_required":"false","customer_address_visible":"true","lable_customer_notes":"ملاحظات","input_placeholder_customer_notes":"ادخل ملاحظات","customer_notes_required":"false","customer_notes_visible":"true","lable_product_coupon_code":"كود الكوبون","input_placeholder_product_coupon_code":"أدخل كود الكوبون هنا للحصول على خصم","product_copoun_code_required":"false","form_submit_button":"اشتري الآن"}',
        'type' => 'json',
        'description' => 'اعدادات فورم الطلب للمتجر',
        'status' => 'active',
    ]);
}

// // get store settings
// function get_store_settings($user_id)
// {
//     $settings = APP\Models\UserStoreSetting::where('user_id', $user_id)->get();

//     return $settings;
// }

// function get_store_parimary_color($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_theme')->first();
//     if ($setting == null) {
//         return '#343035';
//     }

//     return json_decode($setting->value)->primarycolor ?? '#343035';
// }

// function get_store_secondary_color($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_theme')->first();
//     if ($setting == null) {
//         return '#343035';
//     }

//     return json_decode($setting->value)->secondarycolor ?? '#343035';
// }
// // get store color logo
// function get_store_logo($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_logo')->first();
//     if ($setting == null) {
//         return '/asset/v1/users/store/img/logo/store.png';
//     }

//     return $setting->value ?? '/asset/v1/users/store/img/logo/store.png';
// }

// function get_store_body_text_color($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_theme')->first();
//     if ($setting == null) {
//         return '#000000';
//     }

//     return json_decode($setting->value)->bodytextcolor ?? '#000000';
// }

// function get_store_footer_text_color($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_theme')->first();
//     if ($setting == null) {
//         return '#ffffff';
//     }

//     return json_decode($setting->value)->footertextcolor ?? '#ffffff';
// }
// // get store payment methods
// function get_store_payment_methods($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $setting = App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_payment_methods')->first();
//     // if ($setting == null) {
//     //     return '{
//     //     "Cash":{"name":"Cash","status":"active"},
//     //     "Chargily_Pay":{"name":"ChargilyPay","status":"active"},
//     //     "Ccp":{"name":"Ccp","status":"active"},
//     //     "BaridiMob":{"name":"BaridiMob","status":"active"},
//     //     }';
//     // }

//     return json_decode($setting->value);

//     // return $setting->value ?? '{
//     //     "Cash":{"name":"Cash","status":"active"},
//     //     "Chargily_Pay":{"name":"ChargilyPay","status":"active"},
//     //     "Ccp":{"name":"Ccp","status":"active"},
//     //     "BaridiMob":{"name":"BaridiMob","status":"active"},
//     //     }';
// }
// create default seller dashboard settings
function create_seller_dashboard_settings($user, $request)
{
    // add store name to dashboard
    $user->dashboard_settings()->create([
        'key' => 'store_name',
        'value' => $request->store_name,
        'type' => 'string',
        'description' => 'إسم المتجر',
        'status' => 'active',
    ]);
    // add theme
    $user->dashboard_settings()->create([
        'key' => 'dashboard_theme',
        'value' => 'default',
        'type' => 'string',
        'description' => 'تصميم لوحة التحكم',
        'status' => 'active',
    ]);
}
// get_seller_product_category
function get_seller_product_category($product_id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($product_id);
    if ($product->category_id !== null) {
        $category = App\Models\Category::findOrFail($product->category_id);

        return $category->name;
    } else {
        return 'بدون تصنيف';
    }
}
// get_seller_product_price
function get_seller_product_price($product_id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($product_id);
    if ($product->activeDiscount) {
        $price = $product->activeDiscount->discount_amount;

        return $price;
    } else {
        return $product->price;
    }
}
// s_p_has_free_shipping(
function seller_p_has_free_shipping($product_id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($product_id);
    if ($product->free_shipping == 'yes') {
        return 'نعم';
    } else {
        return 'لا';
    }
}

function is_free_shipping_seller($product_id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($product_id);
    if ($product->free_shipping == 'yes') {
        return true;
    } else {
        return false;
    }
}
// seller_product_has_discount
function seller_product_has_discount($id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($id);
    $discount = App\Models\Seller\SellerProductDiscounts::where('product_id', $product->id)->where('status', 'active')
                                                    ->whereDate('start_date', '<=', now())
                                                    ->whereDate('end_date', '>=', now())
                                                    ->first();
    if ($discount !== null) {
        return true;
    } else {
        return false;
    }
}

function seller_product_has_variations($id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($id);
    $vartiations = SellerProductVariations::where('product_id', $product->id)->get();
    if (count($vartiations) > 0) {
        return true;
    } else {
        return false;
    }
}
// get seller product variations data
function get_seller_product_variation_data($id)
{
    $variation = SellerProductVariations::findOrFail($id);

    return $variation;
}
// get seller product attributes data
function get_seller_attribute_data($id)
{
    $attribute = App\Models\Seller\SellerAttribute::findOrFail($id);

    return $attribute;
}

function seller_product_has_attributes($id)
{
    $product = App\Models\Seller\SellerProducts::findOrFail($id);
    $attributes = App\Models\Seller\SellerProductAttributes::where('product_id', $product->id)->get();
    if (count($attributes) > 0) {
        return true;
    } else {
        return false;
    }
}

function get_seller_attribute_name($attribute_id)
{
    $attribute = App\Models\Seller\SellerAttribute::find($attribute_id);
    if ($attribute !== null) {
        return $attribute->name;
    } else {
        return null;
    }
}

function seller_atrribute_has_more_values($attribute_id)
{
    $p_attr = App\Models\Seller\SellerProductAttributes::where('attribute_id', $attribute_id)->get();
    if (count($p_attr) > 1) {
        return true;
    } else {
        return false;
    }
}

function seller_orders_unreaded()
{
    // get_seller_data
    $seller = get_seller_data(auth()->user()->tenant_id);
    // get seller orders
    $orders = App\Models\Seller\SellerOrders::where('seller_id', $seller->id)->where('is_readed', 'false')->get();

    return count($orders);
}

function get_seller_product_data($product_id)
{
    $product = App\Models\Seller\SellerProducts::findOrfail($product_id);

    return $product;
}
// get seller products ids in array
function get_seller_products_ids($seller_id)
{
    $products = App\Models\Seller\SellerProducts::where('seller_id', $seller_id)->get();
    $ids = [];
    foreach ($products as $product) {
        $ids[] = $product->id;
    }

    return $ids;
}

function get_seller_subscription_data($seller_id)
{
    $subscription = App\Models\Seller\SellerPlanSubscription::where('seller_id', $seller_id)->first();

    return $subscription;
}
// $seller_id,
function get_seller_categories($tenant_id)
{
    $slug = tenant_to_slug($tenant_id);
    $categories = App\Models\Category::where('slug', 'like', $slug.'-%')->get();

    return $categories;
}
// check phone visibility autorization
function seller_order_display_phone($order_id)
{
    $order = App\Models\Seller\SellerOrders::findOrFail($order_id);
    if ($order->phone_visiblity == true) {
        return $order->phone;
    } else {
        return '<img src="'.asset('asset/v1/users/dashboard/img/other/lock.png').'" alt="phone" onclick="unlock_phone_number('.$order->id.')" style="cursor: pointer;" />';
    }
}
// check phone visibility autorization
function seller_order_abandoned_display_phone($order_id)
{
    $order = App\Models\Seller\SellerOrderAbandoned::findOrFail($order_id);
    if ($order->phone_visiblity == true) {
        return $order->phone;
    } else {
        return '<img src="'.asset('asset/v1/users/dashboard/img/other/lock.png').'" alt="phone" onclick="unlock_phone_number('.$order->id.')" style="cursor: pointer;" />';
    }
}

// function get_shipping_cost($end_point, $wilaya_id, $dayra_id = 0, $baladia_id = 0)
// {
//     $cost = App\Models\ShippingPrice::where('user_id', get_user_data(tenant('id'))->id)
//                                     ->where('wilaya_id', $wilaya_id)
//                                     ->first();

//     // التأكد من وجود بيانات التسعير
//     if (!$cost) {
//         return 0; // أو أي قيمة افتراضية مناسبة
//     }

//     if ($end_point === 'home') {
//         if ($dayra_id == 0 && $baladia_id == 0) {
//             return $cost->to_home_price ?? 0;
//         } else {
//             if (get_dayra_data($dayra_id)->ar_name === get_wilaya_data($wilaya_id)->ar_name) {
//                 return $cost->to_home_price ?? 0;
//             } else {
//                 return ($cost->to_home_price ?? 0) + ($cost->additional_price ?? 0);
//             }
//         }
//     }

//     return $cost->stop_desck_price ?? 0;
// }

function syncSellerOrderWithGoogleSheet(App\Models\Seller\SellerOrders $order)
{
    // dd(storage_path('app/google-sheets/credentials.json'));
    try {
        // 1. Initialize Google Client
        $client = new Google\Client();

        // 2. Set authentication credentials
        // Correct path - use storage_path() instead of asset()
        $client->setAuthConfig('C:\xampp\htdocs\projects\multi-store\storage/tenantseller\google-sheet/credentials.json');
        $client->addScope(Google\Service\Sheets::SPREADSHEETS);

        // 3. Create Sheets service
        $service = new Google\Service\Sheets($client);
        $spreadsheetId = '1B8TIC-w7qqaAG2U9B6-nm2vhquq5kuMc28j9kqAX96Y';

        // 4. Prepare order data for Google Sheet
        $values = [
            [
                $order->created_at->format('Y-m-d H:i:s'), // Formatted datetime
                $order->order_number,
                $order->customer_name,
                $order->phone,
                $order->shipping_address,
                $order->total_price,
                $order->shipping_cost,
                $order->status,
            ],
        ];

        // 5. Prepare request body
        $body = new Google\Service\Sheets\ValueRange([
            'values' => $values,
        ]);

        // 6. Set parameters
        $params = [
            'valueInputOption' => 'USER_ENTERED', // Changed to USER_ENTERED for better formatting
            'insertDataOption' => 'INSERT_ROWS',   // Explicitly insert new rows
        ];

        // 7. Append data to sheet
        $result = $service->spreadsheets_values->append(
            $spreadsheetId,
            'Sheet1!A1:H', // Updated range to match your 8 columns
            $body,
            $params
        );

        // 8. Return success response
        return [
            'success' => true,
            'updated_cells' => $result->getUpdates()->getUpdatedCells(),
            'updated_range' => $result->getUpdates()->getUpdatedRange(),
        ];
    } catch (Exception $e) {
        // 9. Handle errors
        Log::error('Google Sheets sync failed: '.$e->getMessage());

        return [
            'success' => false,
            'error' => $e->getMessage(),
            'order_id' => $order->id,
        ];
    }
}

function is_seller_has_plan_order($seller_id)
{
    $order = App\Models\Seller\SellerPlanOrder::where('seller_id', $seller_id)->where('status', 'pending')->first();
    if ($order) {
        return true;
    } else {
        return false;
    }
}

// function is_ seller
function is_seller($tenant_id)
{
    $seller = App\Models\Seller\Seller::where('tenant_id', $tenant_id)->first();
    if ($seller) {
        return true;
    } else {
        return false;
    }
}

// function is_seller_aproved
function is_seller_aproved($tenant_id)
{
    $seller = App\Models\Seller\Seller::where('tenant_id', $tenant_id)->first();
    if ($seller && $seller->approval_status == 'approved') {
        return true;
    } else {
        return false;
    }
}
// function is_chargily_settings_exists
// function is_chargily_settings_exists($tenant_id)
// {
//     $user = App\Models\User::where('tenant_id', $tenant_id)->first();
//     $chagily_settings = $user->chargilySettings;
//     if ($chagily_settings) {
//         return true;
//     } else {
//         return false;
//     }
// }
// function is_seller_bank_account_exists
function is_seller_bank_account_exists($tenant_id)
{
    $user = App\Models\User::where('tenant_id', $tenant_id)->first();
    $bank_account = $user->bank_settings;
    if ($bank_account) {
        return true;
    } else {
        return false;
    }
}

if (!function_exists('is_slick_pay_settings_exists')) {
    function is_slick_pay_settings_exists($tenant_id): bool
    {
        $user = App\Models\User::where('tenant_id', $tenant_id)->first();

        return (bool) ($user && $user->slickPaySettings && !empty($user->slickPaySettings->public_key));
    }
}

if (!function_exists('is_seller_slick_pay_authorized')) {
    function is_seller_slick_pay_authorized($tenant_id): bool
    {
        return is_seller_chargily_authorized($tenant_id);
    }
}
// is seller has avatar
function is_seller_has_avatar($tenant_id)
{
    $seller = App\Models\Seller\Seller::where('tenant_id', $tenant_id)->first();
    if ($seller->avatar) {
        return true;
    } else {
        return false;
    }
}
// get seller avatar
function get_seller_avatar($tenant_id)
{
    $seller = App\Models\Seller\Seller::where('tenant_id', $tenant_id)->first();

    return $seller->avatar;
}

function is_seller_product_has_coupon($product_id)
{
    $coupons_products = App\Models\Seller\SellerProductsCoupons::where('product_id', $product_id)->get();
    if ($coupons_products->count() !== 0) {
        return true;
    } else {
        return false;
    }
}

function get_coupon_discount_seller($product_id, $coupon_code, $user_type)
{
    // get user type
    $coupon_discount = 0;
    if (is_product_has_coupon($product_id)) {
        if ($user_type == 'seller') {
            $product = App\Models\Seller\SellerProducts::findOrfail($product_id);
        } elseif ($user_type == 'seller') {
            $product = App\Models\SellerProducts::findOrfail($product_id);
        }

        $coupon = App\Models\userCoupons::where('code', $coupon_code)->where('is_active', 1)->whereDate('start_date', '<=', now())->whereDate('end_date', '>=', now())->first();
        if ($coupon && $coupon->is_active == 1 && $coupon->start_date <= now() && $coupon->end_date >= now() && $coupon->usage_per_user <= $coupon->usage_limit) {
            if ($coupon->type == 'percent') {
                $coupon_discount = ($product->price * $coupon->value) / 100;
            } else {
                $coupon_discount = $coupon->value;
            }

            return $coupon_discount;
        }
    }

    return $coupon_discount;
}

function seller_product_min_qty($product_id)
{
    $product = App\Models\Seller\SellerProducts::findOrfail($product_id);

    return $product->minimum_order_qty ?? 1;
}

function seller_store_url($tenantId)
{
    $store = get_seller_store_name($tenantId);

    $scheme = parse_url(config('app.url'), PHP_URL_SCHEME) ?? 'https';

    return "{$scheme}://{$store}.".config('app.domain');
}

/**
 * Check if the seller is authorized to display/use Chargily Pay on their storefront:
 * 1. Subscribed to Advanced plan (ID 2) or Professional plan (ID 3).
 * OR
 * 2. Has an active Chargily Pay package purchase from platform services with remaining orders (> 0).
 */
function is_seller_chargily_authorized($tenant_id): bool
{
    $seller = get_seller_data($tenant_id);
    if (!$seller) {
        return false;
    }

    // 1. Check if active plan is Advanced (2) or Professional (3)
    $planId = $seller->plan_subscription?->plan_id;
    if (in_array($planId, [2, 3])) {
        return true;
    }

    // 2. Check if seller purchased a Chargily Pay package from platform services with remaining orders
    $user = App\Models\User::where('tenant_id', $tenant_id)->first();
    if ($user) {
        return $user->servicePurchases()
            ->where('status', 'active')
            ->where('orders_remaining', '>', 0)
            ->whereHas('service', function ($query) {
                $query->where('category', 'payment');
            })
            ->exists();
    }

    return false;
}

/**
 * Check if the seller is authorized to display/use Bank Transfer on their storefront:
 * 1. Subscribed to Professional plan (ID 3).
 * OR
 * 2. Has an active Bank Transfer package purchase from platform services with remaining orders (> 0).
 */
function is_seller_bank_transfer_authorized($tenant_id): bool
{
    $seller = get_seller_data($tenant_id);
    if (!$seller) {
        return false;
    }

    // 1. Check if active plan is Professional (3)
    $planId = $seller->plan_subscription?->plan_id;
    if ($planId == 3) {
        return true;
    }

    // 2. Check if seller purchased a Bank Transfer package from platform services with remaining orders
    $user = App\Models\User::where('tenant_id', $tenant_id)->first();
    if ($user) {
        return $user->servicePurchases()
            ->where('status', 'active')
            ->where('orders_remaining', '>', 0)
            ->whereHas('service', function ($query) {
                $query->where('category', 'store_features')
                      ->orWhere('slug', 'like', 'bank_transfer%');
            })
            ->exists();
    }

    return false;
}

/**
 * Check if the digital product has an uploaded file that exists on Cloudflare R2 or local storage.
 * Returns true if not a digital product (so it does not block physical products).
 * Returns true for digital products ONLY if the file actually exists on R2 or local disk.
 */
function is_digital_product_file_available($product): bool
{
    if (!$product) {
        return false;
    }

    // Physical products do not require a downloadable file
    if ($product->product_type !== 'digital') {
        return true;
    }

    if (empty($product->file)) {
        return false;
    }

    return app(\App\Services\Seller\SellerMediaService::class)->hasDigitalFile($product->file);
}

/**
 * Detailed status of seller digital payment prerequisites and readiness.
 *
 * @param string|null $tenant_id
 * @return array
 */
function get_seller_digital_payment_status($tenant_id = null): array
{
    $tenantId = $tenant_id ?: (auth()->check() ? auth()->user()->tenant_id : tenant('id'));
    if (!$tenantId) {
        return [
            'should_alert' => false,
            'has_digital_products' => false,
            'digital_products_count' => 0,
            'is_approved' => false,
            'plan_id' => null,
            'chargily' => ['ready' => false, 'auth' => false, 'by_plan' => false, 'by_service' => false, 'credentials' => false, 'active' => false],
            'bank' => ['ready' => false, 'auth' => false, 'by_plan' => false, 'by_service' => false, 'credentials' => false, 'active' => false],
        ];
    }

    $seller = get_seller_data($tenantId);
    $isApproved = ($seller && $seller->approval_status === 'approved');

    $digitalProductsCount = $seller
        ? \App\Models\Seller\SellerProducts::where('seller_id', $seller->id)->where('product_type', 'digital')->count()
        : 0;
    $hasDigitalProducts = ($digitalProductsCount > 0);

    $user = \App\Models\User::where('tenant_id', $tenantId)->first();
    $planId = $seller?->plan_subscription?->plan_id;

    $pmSetting = $user
        ? \App\Models\UserStoreSetting::where('user_id', $user->id)->where('key', 'store_payment_methods')->first()
        : null;
    $pmObj = $pmSetting?->value ? json_decode($pmSetting->value) : null;

    $chargilyActive = ($pmObj?->Chargily_Pay?->status ?? 'inactive') === 'active';
    $bankActive = (($pmObj?->Ccp?->status ?? 'inactive') === 'active') || (($pmObj?->BaridiMob?->status ?? 'inactive') === 'active');

    // Chargily checks
    $chargilyAuth = is_seller_chargily_authorized($tenantId);
    $chargilyByPlan = in_array($planId, [2, 3]);
    $chargilyByService = !$chargilyByPlan && $chargilyAuth;
    $chargilyCredentials = (!empty($user?->chargilySettings?->public_key) || !empty($user?->chargilySettings?->app_key)) && !empty($user?->chargilySettings?->secret_key);
    $chargilyReady = $isApproved && $chargilyAuth && $chargilyCredentials && $chargilyActive;

    // Bank transfer checks
    $bankAuth = is_seller_bank_transfer_authorized($tenantId);
    $bankByPlan = ($planId == 3);
    $bankByService = !$bankByPlan && $bankAuth;
    $bankCredentials = !empty($user?->bank_settings?->account_number) || !empty($user?->bank_settings?->ccp_number) || !empty($user?->bank_settings?->rip_number);
    $bankReady = $isApproved && $bankAuth && $bankCredentials && $bankActive;

    // The alert is shown if the seller has digital products, but neither digital payment method is fully ready to accept payments
    $shouldAlert = $hasDigitalProducts && !($chargilyReady || $bankReady);

    return [
        'should_alert' => $shouldAlert,
        'has_digital_products' => $hasDigitalProducts,
        'digital_products_count' => $digitalProductsCount,
        'is_approved' => $isApproved,
        'plan_id' => $planId,
        'chargily' => [
            'ready' => $chargilyReady,
            'auth' => $chargilyAuth,
            'by_plan' => $chargilyByPlan,
            'by_service' => $chargilyByService,
            'credentials' => $chargilyCredentials,
            'active' => $chargilyActive,
        ],
        'bank' => [
            'ready' => $bankReady,
            'auth' => $bankAuth,
            'by_plan' => $bankByPlan,
            'by_service' => $bankByService,
            'credentials' => $bankCredentials,
            'active' => $bankActive,
        ],
    ];
}

/**
 * Check if the seller should see the digital payment warning banner.
 *
 * @param string|null $tenant_id
 * @return bool
 */
function should_show_seller_digital_payment_alert($tenant_id = null): bool
{
    $status = get_seller_digital_payment_status($tenant_id);
    return $status['should_alert'] ?? false;
}

/**
 * Assign free plan welcome services to a new seller:
 * - 5 free Chargily Pay orders quota
 * - 3 free Bank Transfer orders quota
 *
 * @param \App\Models\User $user
 * @return void
 */
function assign_free_plan_welcome_services(\App\Models\User $user): void
{
    if (!$user) {
        return;
    }

    // 1. Ensure Chargily Pay 5 orders service exists
    $chargilyService = \App\Models\PlatformService::firstOrCreate(
        ['slug' => 'chargily_pay_5_orders'],
        [
            'name_ar' => 'باقة 5 طلبات دفع شارجلي (Chargily Pay)',
            'name_en' => 'Chargily Pay - 5 Orders Pack',
            'description_ar' => 'باقة تتيح قبول الدفع الإلكتروني بالبطاقة الذهبية و CIB لـ 5 طلبات متجر بنجاح دون أي التزام.',
            'description_en' => 'Trial pack to accept Chargily electronic payments for 5 orders.',
            'icon' => 'fa-solid fa-credit-card',
            'category' => 'payment',
            'price' => 0.00,
            'billing_type' => 'order_quota',
            'orders_limit' => 5,
            'validity_days' => null,
            'credits_amount' => null,
            'badge_text' => 'ترحيبية مجانية',
            'badge_color' => 'secondary',
            'features' => [
                'قبول الدفع بالبطاقة الذهبية وبطاقات CIB لـ 5 طلبات',
                'تأكيد الطلبات تلقائياً فور نجاح عملية الدفع',
                'مشمولة مجاناً مع الخطة المجانية',
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]
    );

    // 2. Ensure Bank Transfer 3 orders service exists
    $bankService = \App\Models\PlatformService::firstOrCreate(
        ['slug' => 'bank_transfer_3_orders'],
        [
            'name_ar' => 'باقة 3 طلبات دفع بالتحويل البنكي',
            'name_en' => 'Bank Transfer - 3 Orders Pack',
            'description_ar' => 'تفعيل خيار الدفع عبر التحويل البنكي و CCP وبريدي موب لـ 3 طلبات في متجرك على الخطة المجانية.',
            'description_en' => 'Accept bank transfer and BaridiMob payments for 3 orders on Free plan.',
            'icon' => 'fa-solid fa-building-columns',
            'category' => 'store_features',
            'price' => 0.00,
            'billing_type' => 'order_quota',
            'orders_limit' => 3,
            'validity_days' => null,
            'credits_amount' => null,
            'badge_text' => 'ترحيبية مجانية',
            'badge_color' => 'secondary',
            'features' => [
                'إمكانية رفع إيصال الدفع البنكي لـ 3 طلبات',
                'دعم الدفع عبر CCP وبريدي موب والتحويلات البنكية',
                'مشمولة مجاناً مع الخطة المجانية',
            ],
            'is_active' => true,
            'sort_order' => 5,
        ]
    );

    // 3. Grant 5 Chargily orders to the seller
    \App\Models\SellerServicePurchase::firstOrCreate(
        [
            'user_id' => $user->id,
            'platform_service_id' => $chargilyService->id,
            'billing_type' => 'order_quota',
        ],
        [
            'paid_amount' => 0.00,
            'status' => 'active',
            'orders_total' => 5,
            'orders_remaining' => 5,
            'meta_data' => [
                'source' => 'free_plan_welcome_bonus',
                'description' => 'رصيد ترحيبي مجاني لـ 5 طلبات دفع شارجيلي مع الخطة المجانية',
            ],
        ]
    );

    // 4. Grant 3 Bank Transfer orders to the seller
    \App\Models\SellerServicePurchase::firstOrCreate(
        [
            'user_id' => $user->id,
            'platform_service_id' => $bankService->id,
            'billing_type' => 'order_quota',
        ],
        [
            'paid_amount' => 0.00,
            'status' => 'active',
            'orders_total' => 3,
            'orders_remaining' => 3,
            'meta_data' => [
                'source' => 'free_plan_welcome_bonus',
                'description' => 'رصيد ترحيبي مجاني لـ 3 طلبات تحويل بنكي مع الخطة المجانية',
            ],
        ]
    );
}





/**
 * Check if the seller is authorized to use Custom Domain:
 * 1. Plan must NOT be Free Plan (ID 1).
 * 2. Plan has 'domane' permission enabled in SellerPlanAuthorizations OR is Advanced (2) or Professional (3).
 */
function is_seller_custom_domain_authorized($tenant_id = null): bool
{
    $tenantId = $tenant_id ?? (Illuminate\Support\Facades\Auth::check() ? Illuminate\Support\Facades\Auth::user()->tenant_id : null);
    if (!$tenantId) {
        return false;
    }

    $seller = get_seller_data($tenantId);
    if (!$seller || !$seller->plan_subscription) {
        return false;
    }

    $planId = $seller->plan_subscription->plan_id;

    // Free plan (ID 1) is never authorized for custom domain
    if ($planId == 1) {
        return false;
    }

    // Check if permission exists in seller_plan_authorizations
    $hasPermission = \App\Models\Seller\SellerPlanAuthorizations::where('plan_id', $planId)
        ->where('permission_key', 'domane')
        ->where('is_enabled', true)
        ->exists();

    if ($hasPermission) {
        return true;
    }

    // Fallback: Paid plans (2, 3)
    return in_array($planId, [2, 3]);
}
