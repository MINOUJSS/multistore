<script>
    function loadAdditionDetails(additionId) {
    const content = document.getElementById('invoice-details-content');
    content.innerHTML = `<div class="text-center">{{ __('dashboard.loading_dots') }}</div>`;

    fetch(`/supplier-panel/wallet/addition/${additionId}`)
        .then(response => {
            if (!response.ok) throw new Error('{{ __('dashboard.data_fetch_error') }}');
            return response.json();
        })
        .then(data => {
            content.innerHTML = `
                <table class="table table-bordered text-center">
                    <tr><th>{{ __('dashboard.transaction_number') }}</th><td>${data.id}</td></tr>
                    <tr><th>{{ __('dashboard.amount') }}</th><td>${data.amount} {{ __('dashboard.currency_dzd') }}</td></tr>
                    <tr><th>{{ __('dashboard.payment_method') }}</th><td>${data.payment_method}</td></tr>
                    <tr><th>{{ __('dashboard.description') }}</th><td>${data.description}</td></tr>
                    <tr><th>{{ __('dashboard.date') }}</th><td>${data.created_at}</td></tr>
                </table>
            `;
        })
        .catch(error => {
            content.innerHTML = `<div class="alert alert-danger text-center">${error.message}</div>`;
        });
}

</script>