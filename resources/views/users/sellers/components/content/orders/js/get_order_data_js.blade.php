<script>
    let baseUrl = '{{ env('APP_URL') }}';
    let baseDomain = '{{ env('APP_DOMAIN') }}'; // سيتم استبدالها عند تحميل الصفحة
    let Seller_domain = window.location.protocol + '//' + '{{ auth()->user()->tenant_id }}.' + baseDomain;
    document.addEventListener("DOMContentLoaded", function() {
        // يمكن تفعيل الأكواد المعلقة هنا لاحقاً إذا لزم الأمر

    });

    // دالة مساعدة لإعادة استخدام كود جلب بيانات الطلب
    async function fetchOrderDetails(orderId) {
        try {
            const response = await fetch(`/seller-panel/order/${orderId}`);
            if (!response.ok) throw new Error('Network response was not ok');
            return await response.json();
        } catch (error) {
            console.error("Error fetching order details:", error);
            throw error;
        }
    }

    // دالة مساعدة لتحديث واجهة بيانات الطلب
    function updateOrderUI(order) {
        // أولاً: جهّز رابط الدفع القادم من السيرفر
        let to_pay_links = "";
        let download_link = "";
        // تحديث معلومات العميل
        document.getElementById("order-number").textContent = `#${order.order_number}`;
        document.getElementById("customer-name").textContent = order.customer_name;

        const phoneElement = document.getElementById("customer-phone");
        phoneElement.innerHTML = order.phone_visiblity ?
            order.phone :
            '<img src="/asset/v1/users/dashboard/img/other/lock.png" alt="phone" style="cursor: pointer;" />';

        document.getElementById("customer-email").textContent = order.email ?? @json(__('dashboard.not_available'));
        document.getElementById("shipping-address").textContent = order.shipping_address;
        document.getElementById("shipping-zipcode").textContent = order.wilaya_id ?? @json(__('dashboard.not_available'));
        document.getElementById("customer-note").textContent = order.note ?? @json(__('dashboard.not_available'));
        if (order.payment_status == 'paid') {
            if (order.download_token != null) {
                download_link = `${baseUrl}/download/${order.download_token}`;
            }
            document.getElementById("payment-status").innerHTML = (order.download_token != null) ?
                `<span class="badge bg-success-subtle text-success border border-success px-3 py-1.5 rounded-pill fw-bold fs-6">{{ __('dashboard.paid') }}</span><div class="mt-2 p-2 bg-light rounded text-start"><small class="fw-semibold">{{ __('dashboard.download_link_digital_product') }}</small><br/><span class="small text-primary text-break dir-ltr">${download_link}</span></div>` :
                '<span class="badge bg-success-subtle text-success border border-success px-3 py-1.5 rounded-pill fw-bold fs-6">{{ __('dashboard.paid') }}</span>';
        } else if (order.payment_status == 'pending') {
            chagily_pay_link = `${Seller_domain}/payments/chargily_pay/${order.id}`;
            verments_pay_link = `${Seller_domain}/payments/verments_pay/${order.id}`;
            to_pay_links = `
            <div id="api-keys" class="mt-3 p-3 bg-white rounded-3 border border-light-subtle shadow-sm text-start" style="direction: rtl; width: 100%;">
                <div class="d-flex align-items-center gap-2 mb-2 text-dark">
                    <i class="fa-solid fa-link text-primary"></i>
                    <small class="fw-bold">{{ __('dashboard.send_payment_link_to_customer') }}</small>
                </div>

                <div class="mb-2.5 p-2.5 bg-light rounded-3 border border-light-subtle">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-bold text-dark text-truncate d-flex align-items-center gap-1" style="min-width: 0;">
                            <i class="fa-solid fa-credit-card text-success flex-shrink-0"></i>
                            <span class="text-truncate">{{ __('dashboard.chargily_cib_edahabia') }}</span>
                        </span>
                        <button type="button" class="btn btn-sm btn-primary py-1 px-2.5 rounded-2 copy-pay-btn fw-bold text-nowrap" style="flex-shrink: 0;" onclick="copyToClipboard('${chagily_pay_link}', this)">
                            <i class="fa-solid fa-copy me-1"></i> {{ __('dashboard.copy_link') }}
                        </button>
                    </div>
                    <div class="p-2 bg-white rounded border text-muted small font-monospace dir-ltr text-nowrap overflow-hidden" style="text-overflow: ellipsis; font-size: 0.75rem; width: 100%;" title="${chagily_pay_link}">
                        ${chagily_pay_link}
                    </div>
                </div>

                <div class="p-2.5 bg-light rounded-3 border border-light-subtle">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-bold text-dark text-truncate d-flex align-items-center gap-1" style="min-width: 0;">
                            <i class="fa-solid fa-building-columns text-info flex-shrink-0"></i>
                            <span class="text-truncate">{{ __('dashboard.bank_transfer_baridimob') }}</span>
                        </span>
                        <button type="button" class="btn btn-sm btn-primary py-1 px-2.5 rounded-2 copy-pay-btn fw-bold text-nowrap" style="flex-shrink: 0;" onclick="copyToClipboard('${verments_pay_link}', this)">
                            <i class="fa-solid fa-copy me-1"></i> {{ __('dashboard.copy_link') }}
                        </button>
                    </div>
                    <div class="p-2 bg-white rounded border text-muted small font-monospace dir-ltr text-nowrap overflow-hidden" style="text-overflow: ellipsis; font-size: 0.75rem; width: 100%;" title="${verments_pay_link}">
                        ${verments_pay_link}
                    </div>
                </div>
            </div>`;

            document.getElementById("payment-status").innerHTML =
                '<span class="badge bg-warning-subtle text-warning border border-warning px-3 py-1.5 rounded-pill fw-bold fs-6">{{ __('dashboard.pending') }}</span>' +
                to_pay_links;
        } else {
            document.getElementById("payment-status").innerHTML =
                '<span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1.5 rounded-pill fw-bold fs-6">{{ __('dashboard.unpaid') }}</span>';
        }
        document.getElementById("payment-method").textContent = order.payment_method ?? @json(__('dashboard.not_available'));
        if (order.payment_method == 'verments') {
            let proofHtml = `
  <div class="col-12 d-flex align-items-center flex-wrap gap-2">
    <p class="mb-0">
      🧾 <strong>{{ __('dashboard.payment_proof_preview') }}</strong>
      <a href="${order.payment_proof}" target="_blank" class="btn btn-primary btn-sm ms-2">
        👁️ {{ __('dashboard.view_proof') }}
      </a>
    </p>
`;

            if (order.payment_status === 'pending') {
                proofHtml += `
    <button class="btn btn-success btn-sm ms-2" id="acceptPaymentProof">
      ✅ {{ __('dashboard.accept_payment') }}
    </button>
    <button class="btn btn-danger btn-sm ms-2" id="rejectPaymentProof">
      🚫 {{ __('dashboard.refuse_payment_cancel_order') }}
    </button>
  `;
            }

            proofHtml += `</div>`;

            document.getElementById("payment_proof").innerHTML = proofHtml;

            //script for accept and reject payment proof
            setTimeout(() => {
                const acceptBtn = document.getElementById("acceptPaymentProof");
                const rejectBtn = document.getElementById("rejectPaymentProof");

                if (!acceptBtn || !rejectBtn) return;

                // --- زر قبول الدفع ---
                acceptBtn.addEventListener("click", async function(e) {
                    e.preventDefault();

                    const confirmResult = await Swal.fire({
                        title: @json(__('dashboard.confirm_operation')),
                        text: @json(__('dashboard.confirm_accept_proof_text')),
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: @json(__('dashboard.yes_confirm')),
                        cancelButtonText: @json(__('dashboard.cancel')),
                        reverseButtons: true
                    });

                    if (!confirmResult.isConfirmed) return;

                    try {
                        const response = await fetch(
                            `/seller-panel/order/${order.id}/accept-payment`, {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Content-Type": "application/json"
                                },
                                body: JSON.stringify({
                                    status: "accepted"
                                })
                            });

                        const result = await response.json();

                        if (response.ok) {
                            await Swal.fire({
                                icon: "success",
                                title: @json(__('dashboard.success')),
                                text: "✅ " + @json(__('dashboard.payment_proof_accepted_success')),
                                confirmButtonText: @json(__('dashboard.ok'))
                            });
                            location.reload();
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: @json(__('dashboard.error')),
                                text: "❌ " + (result.message || @json(__('dashboard.cannot_accept_payment'))),
                                confirmButtonText: @json(__('dashboard.ok'))
                            });
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire({
                            icon: "warning",
                            title: @json(__('dashboard.connection_failed')),
                            text: "⚠️ " + @json(__('dashboard.server_connection_failed')),
                            confirmButtonText: @json(__('dashboard.ok'))
                        });
                    }
                });

                // --- زر رفض الدفع ---
                rejectBtn.addEventListener("click", async function(e) {
                    e.preventDefault();

                    const confirmResult = await Swal.fire({
                        // title: "تأكيد الرفض",
                        // text: "هل تريد رفض إثبات الدفع؟",
                        // icon: "warning",
                        // showCancelButton: true,
                        // confirmButtonText: "نعم، رفض",
                        // cancelButtonText: @json(__('dashboard.cancel')),
                        // reverseButtons: true
                        title: @json(__('dashboard.important_warning')),
                        html: `
            <p class="text-start" style="direction: rtl;">
                <strong>{{ __('dashboard.legal_notice') }}</strong><br>
                {!! __('dashboard.refuse_proof_legal_warning') !!}
                
                
            </p>
        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: @json(__('dashboard.yes_refuse_proof')),
                        cancelButtonText: @json(__('dashboard.cancel_contact_support')),
                        focusCancel: true,
                        customClass: {
                            popup: 'swal2-rtl'
                        } // إذا أردت تنسيق RTL
                    });

                    if (!confirmResult.isConfirmed) return;

                    try {
                        const response = await fetch(
                            `/seller-panel/order/${order.id}/reject-payment`, {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Content-Type": "application/json"
                                },
                                body: JSON.stringify({
                                    status: "rejected"
                                })
                            });

                        const result = await response.json();

                        if (response.ok) {
                            await Swal.fire({
                                // icon: "info",
                                // title: "تم الرفض",
                                // text: "🚫 تم رفض إثبات الدفع وإلغاء الطلب.",
                                // confirmButtonText: @json(__('dashboard.ok'))
                                icon: 'success',
                                title: @json(__('dashboard.payment_proof_refused_title')),
                                text: @json(__('dashboard.payment_proof_refused_text'))
                            });
                            location.reload();
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: @json(__('dashboard.error')),
                                text: "❌ " + (result.message || @json(__('dashboard.cannot_refuse_payment'))),
                                confirmButtonText: @json(__('dashboard.ok'))
                            });
                        }
                    } catch (error) {
                        console.error(error);
                        Swal.fire({
                            icon: "warning",
                            title: @json(__('dashboard.connection_failed')),
                            text: "⚠️ " + @json(__('dashboard.server_connection_failed')),
                            confirmButtonText: @json(__('dashboard.ok'))
                        });
                    }
                });
            }, 300); // نضيف تأخير بسيط لضمان أن الأزرار أضيفت فعلاً للـ DOM


            //end script for accept and reject payment proof
        }

        // تحديث المعلومات المالية
        document.getElementById("shipping-cost").textContent = parseFloat(order.shipping_cost).toFixed(2).replace(
            /\B(?=(\d{3})+(?!\d))/g, ",") + ` {{ __('dashboard.currency_dzd') }}`;
        document.getElementById("discount").textContent = parseFloat(order.discount).toFixed(2).replace(
            /\B(?=(\d{3})+(?!\d))/g, ",") + ` {{ __('dashboard.currency_dzd') }}`;
        document.getElementById("total-price").textContent = parseFloat(order.total_price).toFixed(2).replace(
            /\B(?=(\d{3})+(?!\d))/g, ",") + ` {{ __('dashboard.currency_dzd') }}`;

        return order; // لإمكانية استخدامها في سلسلة promises
    }

    // دالة مساعدة لتحديث جدول العناصر
    function updateOrderItemsTable(order) {
        const orderItemsTable = document.getElementById("order-items");
        orderItemsTable.innerHTML = "";

        let subTotal = order.items.reduce((total, item) => {
            const price = item.product.activediscount ?
                item.product.activediscount.discount_amount :
                item.unit_price;
            return total + (item.quantity * price);
        }, 0);

        document.getElementById("subtotal-price").textContent = parseFloat(subTotal).toFixed(2).replace(
            /\B(?=(\d{3})+(?!\d))/g, ",") + ` {{ __('dashboard.currency_dzd') }}`;

        order.items.forEach(item => {
            const productName = item.product?.name ?? @json(__('dashboard.not_available'));
            const variationColor = item.variation?.color ?? @json(__('dashboard.unspecified'));
            const attributeDetails = item.attribute ?
                `${item.attribute.attribute?.name ?? @json(__('dashboard.no_attribute_name'))}: ${item.attribute.value}` :
                @json(__('dashboard.no_attributes'));

            const currentPrice = item.product.activediscount ?
                item.product.activediscount.discount_amount + ' {{ __('dashboard.currency_dzd') }}' :
                item.unit_price + ' {{ __('dashboard.currency_dzd') }}';

            const totalPrice = item.product.activediscount ?
                item.quantity * item.product.activediscount.discount_amount :
                item.quantity * item.unit_price;

            const deleteButton = order.items.length <= 1 ?
                '' :
                `<span class="badge rounded-pill bg-danger cursor-pointer" onclick="deleteOrderItem(${order.id}, ${item.id})">{{ __('dashboard.delete') }}</span>`;

            orderItemsTable.innerHTML += `
            <tr id="order-item-${item.id}">
                <td>
                    ${productName} 
                    <br>  
                    <small>{{ __('dashboard.color') }}: ${item.variation 
                        ? `<div style="border:1px solid #000;width:20px;height:20px;background-color:${variationColor};display:inline-block;"></div>` 
                        : variationColor} - ${attributeDetails}</small>
                </td> 
                <td>${item.quantity}</td>
                <td>${parseFloat(currentPrice).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}</td>
                <td class="text-center">${deleteButton}</td>
                <td>${parseFloat(totalPrice).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")} {{ __('dashboard.currency_dzd') }}</td>
            </tr>
        `;
        });
    }

    // حذف عنصر من الطلب
    async function deleteOrderItem(orderId, itemId) {
        try {
            // حذف العنصر من قاعدة البيانات
            await fetch('/seller-panel/delete-order-item/' + itemId);

            // إزالة العنصر من الواجهة فوراً
            const itemElement = document.getElementById(`order-item-${itemId}`);
            if (itemElement) itemElement.remove();

            // تحديث بيانات الطلب بعد التأخير
            setTimeout(async () => {
                try {
                    const order = await fetchOrderDetails(orderId);
                    updateOrderUI(order);
                    updateOrderItemsTable(order);
                } catch (error) {
                    console.error("Error updating order after deletion:", error);
                }
            }, 2000);
        } catch (error) {
            console.error("Error deleting order item:", error);
        }
    }

    // جلب بيانات الولاية
    async function print_wilaya_name(id) {
        try {
            const response = await fetch('/seller-panel/get-wilaya-data/' + id);
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();
            document.getElementById("shipping-city").textContent = data.ar_name;
        } catch (error) {
            console.error('Error fetching wilaya data:', error);
        }
    }

    // عرض تفاصيل الطلب
    async function view_order(orderId) {
        try {
            const order = await fetchOrderDetails(orderId);
            await updateOrderUI(order);
            updateOrderItemsTable(order);
            print_wilaya_name(order.wilaya_id);

            // فتح المودال
            const modal = new bootstrap.Modal(document.getElementById("viewOrderModal"));
            modal.show();
        } catch (error) {
            console.error("Error in view_order function:", error);
        }
    }
    //-----كود نسخ و لصق الرابط----
    function copyToClipboard(text, btnElement) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                showCopySuccess(btnElement);
            }).catch(err => {
                fallbackCopyText(text, btnElement);
            });
        } else {
            fallbackCopyText(text, btnElement);
        }
    }

    function showCopySuccess(btnElement) {
        if (!btnElement) return;
        const originalHtml = btnElement.innerHTML;
        const originalStyle = btnElement.getAttribute('style') || '';

        btnElement.innerHTML = '<i class="fa-solid fa-check me-1"></i> {{ __('dashboard.copied') }}';
        btnElement.classList.remove('btn-primary', 'btn-outline-primary');
        btnElement.classList.add('btn-success');
        btnElement.style.cssText = originalStyle +
            '; background-color: #10b981 !important; border-color: #10b981 !important; color: #ffffff !important;';

        setTimeout(() => {
            btnElement.innerHTML = originalHtml;
            btnElement.classList.remove('btn-success');
            btnElement.classList.add('btn-primary');
            btnElement.style.cssText = originalStyle;
        }, 2000);
    }

    function fallbackCopyText(text, btnElement) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            showCopySuccess(btnElement);
        } catch (err) {
            console.error('Fallback copy failed', err);
        }
        document.body.removeChild(textArea);
    }
    //---نهاية كود نسخ و لصق الرابط----
</script>
