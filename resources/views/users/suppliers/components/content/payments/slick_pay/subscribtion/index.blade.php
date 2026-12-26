@include('users.components.payments.slick_pay_checkout', [
    'role' => 'supplier',
    'context' => 'subscription',
    'paymentType' => 'supplier_subscription',
    'referenceId' => get_supplier_data(auth()->user()->tenant_id)->id,
    'backUrl' => route('supplier.subscription'),
    'backLabel' => __('dashboard.back_to_plans'),
])
