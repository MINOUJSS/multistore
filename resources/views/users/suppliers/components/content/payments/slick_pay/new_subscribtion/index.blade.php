@include('users.components.payments.slick_pay_checkout', [
    'role' => 'supplier',
    'context' => 'new_subscription',
    'paymentType' => 'new_supplier_subscription',
    'referenceId' => get_supplier_data(auth()->user()->tenant_id)->id,
    'backUrl' => route('supplier.subscription'),
    'backLabel' => __('dashboard.back_to_plans'),
])
