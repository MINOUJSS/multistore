<script>
    let offerRowCounters = { add: 0, edit: 0 };

    function renderOfferTypeFields(offerType, prefix, idx, data = {}) {
        const freeQty = data.free_qty ?? 1;
        const giftName = data.gift_name ?? '';
        const bundlePrice = data.bundle_price ?? '';
        const discountValue = data.discount_value ?? '';

        return `
            <div class="col-md-3 offer-field-group offer-field-free-qty ${offerType === 'buy_x_get_y' ? '' : 'd-none'}">
                <label class="form-label small fw-bold">{{ __('dashboard.offer_free_qty_label') }}</label>
                <input type="number" class="form-control" name="${prefix}[${idx}][free_qty]" min="1" value="${freeQty}">
            </div>
            <div class="col-md-3 offer-field-group offer-field-gift-name ${offerType === 'gift' ? '' : 'd-none'}">
                <label class="form-label small fw-bold">{{ __('dashboard.offer_gift_name_label') }}</label>
                <input type="text" class="form-control" name="${prefix}[${idx}][gift_name]" value="${escapeOfferAttr(giftName)}" placeholder="{{ __('dashboard.offer_gift_placeholder') }}">
            </div>
            <div class="col-md-3 offer-field-group offer-field-bundle-price ${offerType === 'fixed_bundle' ? '' : 'd-none'}">
                <label class="form-label small fw-bold">{{ __('dashboard.offer_bundle_price_label') }}</label>
                <input type="number" step="0.01" min="0" class="form-control" name="${prefix}[${idx}][bundle_price]" value="${bundlePrice}" placeholder="0.00">
            </div>
            <div class="col-md-3 offer-field-group offer-field-discount-value ${(offerType === 'percentage' || offerType === 'fixed') ? '' : 'd-none'}">
                <label class="form-label small fw-bold">${offerType === 'percentage' ? @json(__('dashboard.discount_percentage')) : @json(__('dashboard.offer_fixed_discount_label'))}</label>
                <input type="number" step="0.01" min="0" class="form-control" name="${prefix}[${idx}][discount_value]" value="${discountValue}" placeholder="0">
            </div>
        `;
    }

    function escapeOfferAttr(val) {
        if (val === null || typeof val === 'undefined') return '';
        return String(val)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function addProductOfferRow(mode, data = {}) {
        const prefix = mode === 'edit' ? 'offers' : 'add_offers';
        const containerId = mode === 'edit' ? '#edit_product_offers_container' : '#add_product_offers_container';
        const idx = offerRowCounters[mode]++;
        const offerType = data.offer_type || 'buy_x_get_y';
        const offerIdInput = data.id ? `<input type="hidden" name="${prefix}[${idx}][id]" value="${data.id}">` : '';
        const isFreeShipping = data.free_shipping ? 'checked' : '';
        const isActive = (!data.status || data.status === 'active') ? 'checked' : '';

        const html = `
            <div class="offer-item-card border rounded-3 p-3 mt-3 mb-2 position-relative bg-light" data-offer-id="${data.id || ''}">
                ${offerIdInput}
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">{{ __('dashboard.offer_title_label') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="${prefix}[${idx}][title]" value="${escapeOfferAttr(data.title || '')}" placeholder="{{ __('dashboard.offer_title_placeholder') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">{{ __('dashboard.offer_type_label') }}</label>
                        <select class="form-select offer-type-selector" name="${prefix}[${idx}][offer_type]">
                            <option value="buy_x_get_y" ${offerType === 'buy_x_get_y' ? 'selected' : ''}>{{ __('dashboard.offer_type_buy_x_get_y') }}</option>
                            <option value="gift" ${offerType === 'gift' ? 'selected' : ''}>{{ __('dashboard.offer_type_gift') }}</option>
                            <option value="fixed_bundle" ${offerType === 'fixed_bundle' ? 'selected' : ''}>{{ __('dashboard.offer_type_fixed_bundle') }}</option>
                            <option value="percentage" ${offerType === 'percentage' ? 'selected' : ''}>{{ __('dashboard.offer_type_percentage') }}</option>
                            <option value="fixed" ${offerType === 'fixed' ? 'selected' : ''}>{{ __('dashboard.offer_type_fixed') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">{{ __('dashboard.offer_buy_qty_label') }}</label>
                        <input type="number" class="form-control" name="${prefix}[${idx}][buy_qty]" min="1" value="${data.buy_qty ?? 2}" required>
                    </div>
                    ${renderOfferTypeFields(offerType, prefix, idx, data)}
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">{{ __('dashboard.offer_badge_label') }}</label>
                        <input type="text" class="form-control" name="${prefix}[${idx}][badge]" value="${escapeOfferAttr(data.badge || '')}" placeholder="{{ __('dashboard.offer_badge_placeholder') }}">
                    </div>
                    <div class="col-md-4 d-flex gap-3 align-items-center pt-2">
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="${prefix}[${idx}][free_shipping]" value="0">
                            <input class="form-check-input" type="checkbox" name="${prefix}[${idx}][free_shipping]" value="1" ${isFreeShipping}>
                            <label class="form-check-label small fw-semibold">{{ __('dashboard.free_shipping') }}</label>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="${prefix}[${idx}][status]" value="inactive">
                            <input class="form-check-input" type="checkbox" name="${prefix}[${idx}][status]" value="active" ${isActive}>
                            <label class="form-check-label small fw-semibold">{{ __('dashboard.enabled') }}</label>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 start-100 translate-middle rounded-circle remove-offer-card" style="width:28px;height:28px;padding:0;" title="{{ __('dashboard.delete') }}">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        `;

        $(containerId).append(html);
    }

    $(document).on('change', '.offer-type-selector', function() {
        const type = $(this).val();
        const card = $(this).closest('.offer-item-card');

        card.find('.offer-field-group').addClass('d-none');
        if (type === 'buy_x_get_y') {
            card.find('.offer-field-free-qty').removeClass('d-none');
        } else if (type === 'gift') {
            card.find('.offer-field-gift-name').removeClass('d-none');
        } else if (type === 'fixed_bundle') {
            card.find('.offer-field-bundle-price').removeClass('d-none');
        } else if (type === 'percentage' || type === 'fixed') {
            card.find('.offer-field-discount-value').removeClass('d-none');
            card.find('.offer-field-discount-value label').text(
                type === 'percentage' ? @json(__('dashboard.discount_percentage')) : @json(__('dashboard.offer_fixed_discount_label'))
            );
        }
    });

    $(document).on('click', '.remove-offer-card', function() {
        const card = $(this).closest('.offer-item-card');
        const offerId = card.data('offer-id');

        if (offerId) {
            $.ajax({
                url: '/supplier-panel/product/offer/delete/' + offerId,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    card.remove();
                },
                error: function(xhr) {
                    console.error('Error deleting offer:', xhr.responseText);
                }
            });
        } else {
            card.remove();
        }
    });

    window.renderEditProductOffers = function(offers) {
        const container = $('#edit_product_offers_container');
        container.html('');
        offerRowCounters.edit = 0;

        if (Array.isArray(offers) && offers.length > 0) {
            offers.forEach(function(offer) {
                addProductOfferRow('edit', offer);
            });
        }
    };
</script>
