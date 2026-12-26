@include('users.components.payments.slick_pay_checkout', [
    'role' => 'seller',
    'context' => 'subscription',
    'paymentType' => 'seller_subscription',
    'referenceId' => get_seller_data(auth()->user()->tenant_id)->id,
    'backUrl' => route('seller.subscription'),
    'backLabel' => __('dashboard.back_to_plans'),
])
