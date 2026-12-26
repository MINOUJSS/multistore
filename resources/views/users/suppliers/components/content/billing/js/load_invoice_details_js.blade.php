<!-- سكريبت جلب تفاصيل الفاتورة -->
<script>
    function loadInvoiceDetails(invoiceId) {
        const container = document.getElementById('invoice-details-content');
        container.innerHTML = `<div class="text-center">{{ __('dashboard.loading_dots') }}</div>`;

        fetch(`/supplier-panel/billing/invoice/data/${invoiceId}`)
            .then(response => response.json())
            .then(data => {
                let statusBadge = data.status === 'paid' ? 'bg-success' : 'bg-warning';

                let html = `
                    <h5>{{ __('dashboard.invoice_number_colon') }} <span>${data.invoice_number}</span></h5>
                    <p><strong>{{ __('dashboard.date') }}:</strong> <span>${data.invoice_date}</span></p>
                    <p><strong>{{ __('dashboard.total_amount') }}:</strong> <span>${Number(data.total_amount).toLocaleString()} {{ __('dashboard.currency_dzd') }}</span></p>
                    <p><strong>{{ __('dashboard.payment_method') }}:</strong> <span>${data.payment_method==null?'{{ __('dashboard.not_available') }}':data.payment_method}</span></p>
                    <p><strong>{{ __('dashboard.status') }}:</strong> <span class="badge ${statusBadge}">${data.status === 'paid' ? '{{ __('dashboard.paid') }}' : '{{ __('dashboard.unpaid') }}'}</span></p>
                    <hr>
                    <h5>{{ __('dashboard.items_details_colon') }}</h5>
                    <ul class="list-group mb-3">
                `;

                data.details.forEach((item, index) => {
                    html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            ${index + 1}. ${item.item_name}
                            <span>${item.quantity} × ${Number(item.unit_price).toLocaleString()} {{ __('dashboard.currency_dzd') }}</span>
                        </li>
                    `;
                });

                html += `</ul>`;

                if (data.status !== 'paid') {
                    html += `
                        <form action="/supplier-panel/billing/pay/invoice/${invoiceId}/redirect" method="POST">
                            <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                            <input type="hidden" name="invoice_id" value="${invoiceId}">

                            <h5>{{ __('dashboard.select_payment_method') }}</h5>
                            <select class="form-select mb-3" name="payment_method" required>
                                <option value="">{{ __('dashboard.select_method_option') }}</option>
                                <option value="wallet">{{ __('dashboard.my_platform_balance') }}</option>
                                <option value="credit-card">{{ __('dashboard.credit_card') }}</option>
                                <option value="slick-pay">{{ __('dashboard.pay_via_slick_pay_title') }}</option>
                                <option value="baridi-mob">{{ __('dashboard.baridi_mob') }}</option>
                                <option value="ccp">{{ __('dashboard.algerie_poste_ccp') }}</option>
                            </select>

                            <button type="submit" class="btn btn-success w-100">{{ __('dashboard.complete_payment') }}</button>
                        </form>
                    `;
                }

                container.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                container.innerHTML = `<div class="text-danger text-center">{{ __('dashboard.error_loading_invoice_details') }}</div>`;
            });
    }
</script>