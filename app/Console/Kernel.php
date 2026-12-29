<?php

namespace App\Console;

use App\Models\BalanceTransaction;
use App\Models\FinancialLedger;
use App\Models\Seller\SellerPlanOrder;
use App\Models\Seller\SellerPlanSubscription;
use App\Models\Supplier\SupplierPlanOrder;
use App\Models\Supplier\SupplierPlanSubscription;
use App\Models\User;
use App\Notifications\Users\Sellers\SubscriptionExpiredNotification as SellerSubscriptionExpiredNotification;
use App\Notifications\Users\Suppliers\SubscriptionExpiredNotification as SupplierSubscriptionExpiredNotification;
use App\Services\Users\Suppliers\TelegramService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
        /*::::::::::::::::::::::::::::::::::::::::::::
                  التعامل مع الملفات الإحتياطية
        :::::::::::::::::::::::::::::::::::::::::::::*/
        // $schedule->command('backup:clean')->dailyAt('1:00');
        $schedule->command('backup:run')->dailyAt('2:00');
        /*::::::::::::::::::::::::::::::::::::::::::::
                       تقرير عن حالة السيرفر
        :::::::::::::::::::::::::::::::::::::::::::::*/
        $schedule->command('server:status')->everyFiveMinutes();
        /*:::::::::::::::::::::::::::::::::::::::::::::::::::::
        // تقرير المالي اليومي
        :::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
        $schedule->call(function () {
            $today = now()->startOfDay();

            $income = FinancialLedger::where('type', 'income')
                ->where('created_at', '>=', $today)
                ->sum('amount');

            $expense = FinancialLedger::where('type', 'expense')
                ->where('created_at', '>=', $today)
                ->sum('amount');

            if ($income == 0 && $expense == 0) {
                return;
            }

            $message = "
            📊 <b>التقرير المالي اليومي</b>

            💰 إجمالي المداخيل: {$income}
            💸 إجمالي المصاريف: {$expense}
            📈 الصافي: ".($income - $expense).'
            📅 التاريخ: '.now()->format('Y-m-d');

            app(TelegramService::class)
                ->sendMessage(config('telegram.admin_chat_id'), trim($message));
        })->dailyAt('23:59');
        /*:::::::::::::::::::::::::::::::::::::::::::::::::::::
                تنبيه عن وجود دفع عن طريق تحويل بنكي
        :::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
        // 1-بالنسبة لطلبات الإشتراك للبائعين
        $schedule->call(function () {
            $orders = SellerPlanOrder::all();
            foreach ($orders as $order) {
                if (
                    !in_array($order->payment_method, ['wallet', 'chargily', null])
                    && $order->status === 'pending'
                ) {
                    $telegram = app(TelegramService::class);

                    $amount = ($order->price - $order->discount);

                    $message = "
                💰 <b>طلب اشتراك تاجر يحتاج موافقة</b>

                👤 التاجر: {$order->seller->full_name}
                💵 المبلغ: {$amount}
                💳 طريقة الدفع: {$order->payment_method}
                🕒 الوقت: {$order->created_at->format('Y-m-d H:i')}
                ";

                    $telegram->sendMessage(
                        config('telegram.admin_chat_id'),
                        trim($message)
                    );
                }
            }
        })->hourly();
        // 2-بالنسبة لطلبات الإشتراك للموردين
        $schedule->call(function () {
            $orders = SupplierPlanOrder::all();
            foreach ($orders as $order) {
                if (
                    !in_array($order->payment_method, ['wallet', 'chargily', null])
                    && $order->status === 'pending'
                ) {
                    $telegram = app(TelegramService::class);

                    $amount = ($order->price - $order->discount);

                    $message = "
                💰 <b>طلب اشتراك مورد يحتاج موافقة</b>

                👤 المورد: {$order->supplier->full_name}
                💵 المبلغ: {$amount}
                💳 طريقة الدفع: {$order->payment_method}
                🕒 الوقت: {$order->created_at->format('Y-m-d H:i')}
                ";

                    $telegram->sendMessage(
                        config('telegram.admin_chat_id'),
                        trim($message)
                    );
                }
            }
        })->hourly();
        // 3-بالنسبة لطلبات الشحن
        $schedule->call(function () {
            $balancetransactions = BalanceTransaction::all();
            foreach ($balancetransactions as $transaction) {
                if ($transaction->status === 'pending') {
                    $telegram = app(TelegramService::class);

                    $message = "
                    💰 <b>طلب شحن رصيد يحتاج مراجعة</b>

                    👤 المستخدم: {$transaction->user->name}
                    💵 المبلغ: {$transaction->amount}
                    🕒 الوقت: {$transaction->created_at->format('Y-m-d H:i')}
                    ";

                    $telegram->sendMessage(
                        config('telegram.admin_chat_id'),
                        trim($message)
                    );
                }
            }
        })->hourly();

        /*::::::::::::::::::::::::::::::::::::::::::::::::::::

        :::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
        // تغيير الإشتراكات المنتهية الصلاحية إلى الخطة المجانية
        // إشتركات الموردين الذين ينتهون صلاحية الاشتراك
        $schedule->call(function () {
            $today = now();

            $expiredSubscriptions = SupplierPlanSubscription::where('plan_id', '!=', 1)->whereDate('subscription_end_date', '<=', $today)->get();

            foreach ($expiredSubscriptions as $subscription) {
                // حفظ نسخة من بيانات المورد
                $supplierId = $subscription->supplier_id;
                $oldPlanId = $subscription->plan_id;

                // إعادة تعيين الاشتراك إلى الخطة المجانية
                $subscription->update([
                    'plan_id' => 1, // الخطة المجانية
                    'duration' => 0,
                    'price' => 0,
                    'discount' => 0,
                    'payment_method' => null,
                    'payment_status' => 'unpaid',
                    'status' => 'free',
                    'subscription_start_date' => now(),
                    'subscription_end_date' => now(),
                ]);

                // 📝 تسجيل العملية في السجل
                Log::info("تمت إعادة المورد ID {$supplierId} إلى الخطة المجانية بعد انتهاء الاشتراك (الخطة السابقة ID {$oldPlanId}).");

                // 🔔 إرسال إشعار للمورد
                // $user = User::find($supplierId); // يفترض أن supplier_id = user_id
                $user = get_user_data_from_supplier_id($supplierId);
                if ($user) {
                    Notification::send($user, new SupplierSubscriptionExpiredNotification());
                }
            }
        })->daily();
        // إشتركات التجار الذين ينتهون صلاحية الاشتراك
        $schedule->call(function () {
            $today = now();

            $expiredSubscriptions = SellerPlanSubscription::where('plan_id', '!=', 1)->whereDate('subscription_end_date', '<=', $today)->get();

            foreach ($expiredSubscriptions as $subscription) {
                // حفظ نسخة من بيانات المورد
                $sellerId = $subscription->seller_id;
                $oldPlanId = $subscription->plan_id;

                // إعادة تعيين الاشتراك إلى الخطة المجانية
                $subscription->update([
                    'plan_id' => 1, // الخطة المجانية
                    'duration' => 0,
                    'price' => 0,
                    'discount' => 0,
                    'payment_method' => null,
                    'payment_status' => 'unpaid',
                    'status' => 'free',
                    'subscription_start_date' => now(),
                    'subscription_end_date' => now(),
                ]);

                // 📝 تسجيل العملية في السجل
                Log::info("تمت إعادة المورد ID {$sellerId} إلى الخطة المجانية بعد انتهاء الاشتراك (الخطة السابقة ID {$oldPlanId}).");

                // 🔔 إرسال إشعار للمورد
                // $user = User::find($sellerId); // يفترض أن seller_id = user_id
                $user = get_user_data_from_seller_id($sellerId);
                if ($user) {
                    Notification::send($user, new SellerSubscriptionExpiredNotification());
                }
            }
        })->daily();
        // telegram response
        // $schedule->command('telegram:fetch-updates')->everyMinute();

        /*:::::::::::::::::::::::::::::::::::::::::::::::::::::
        // تقارير زوار المتاجر عبر تيليغرام (يومي، أسبوعي، شهري)
        :::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
        // 1- التقرير اليومي: مقارنة زوار اليوم مع الأمس وإبراز المنتجات الأكثر زيارة وتوجيهات التحويل
        $schedule->command('store:send-visitors-report daily')->dailyAt('21:30');

        // 2- التقرير الأسبوعي: يرسل مساء كل سبت لمراجعة أداء الأسبوع مقارنة بالأسبوع السابق
        $schedule->command('store:send-visitors-report weekly')->weeklyOn(6, '21:30');

        // 3- التقرير الشهري: يرسل صباح أول يوم من كل شهر لمراجعة أداء الشهر كاملاً
        $schedule->command('store:send-visitors-report monthly')->monthlyOn(1, '09:00');

        /*:::::::::::::::::::::::::::::::::::::::::::::::::::::
        // 4- التقرير الأسبوعي الذكي لمدير الوكلاء واستكشاف التقنيات عبر تيليغرام
        :::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
        $schedule->command('ai:weekly-brief --telegram')->weeklyOn(1, '09:00');

        /*:::::::::::::::::::::::::::::::::::::::::::::::::::::
        // 5- حوار واستقبال أوامر تيليغرام الموجهة لمدير الوكلاء (ManagerAgent)
        :::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
        $schedule->command('ai:telegram-chat')->everyMinute()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected $commands = [
        Commands\MakeServiceCommand::class,
        Commands\FetchTelegramUpdates::class,
        Commands\SendStoreVisitorsReport::class,
        Commands\MigrateSellerMediaToR2::class,
        Commands\MigrateSupplierMediaToR2::class,
        Commands\GenerateWeeklyAiBriefCommand::class,
        Commands\TelegramAiChatCommand::class,
    ];

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
