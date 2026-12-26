@include('users.components.payments.slick_pay_checkout', [
    'role' => 'seller',
    'context' => 'index',
    'paymentType' => 'wallet_topup',
    'backUrl' => route('seller.wallet'),
    'backLabel' => __('dashboard.back'),
])
