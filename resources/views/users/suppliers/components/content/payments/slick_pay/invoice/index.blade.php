@include('users.components.payments.slick_pay_checkout', [
    'role' => 'supplier',
    'context' => 'invoice',
    'paymentType' => 'user_invoice',
    'backUrl' => route('supplier.billing'),
    'backLabel' => __('dashboard.back_to_invoices'),
])
