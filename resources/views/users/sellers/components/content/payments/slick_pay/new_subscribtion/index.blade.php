@include('users.components.payments.slick_pay_checkout', [
    'role' => 'seller',
    'context' => 'new_subscription',
    'paymentType' => 'new_seller_subscription',
    'referenceId' => get_seller_data(auth()->user()->tenant_id)->id,
    'backUrl' => route('seller.subscription'),
    'backLabel' => __('dashboard.back_to_plans'),
])
