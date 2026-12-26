@include('users.components.payments.slick_pay_checkout', [
    'role' => 'supplier',
    'context' => 'index',
    'paymentType' => 'wallet_topup',
    'backUrl' => route('supplier.wallet'),
    'backLabel' => __('dashboard.back'),
])
