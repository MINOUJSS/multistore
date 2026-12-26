@include('users.components.payments.slick_pay_checkout', [
    'role' => 'seller',
    'context' => 'invoice',
    'paymentType' => 'user_invoice',
    'backUrl' => route('seller.billing'),
    'backLabel' => __('dashboard.back_to_invoices'),
])
