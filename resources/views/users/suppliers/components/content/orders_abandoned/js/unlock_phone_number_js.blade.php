<script>
    function unlock_phone_number(order_id) {
        Swal.fire({
            title: @json(__("dashboard.confirm_dialog_title")),
            text: @json(__("dashboard.unlock_phone_confirm")),
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: @json(__("dashboard.yes_unlock_phone")),
            cancelButtonText: @json(__("dashboard.cancel"))
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/supplier-panel/order-abandoned/unlock-phone-number/${order_id}`,
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                    },
                    success: function(response) {
                        console.log(response);
                        if (response.status == 'error') {
                            Swal.fire({
                                title: @json(__("dashboard.error")),
                                text: response.message,
                                icon: "error",
                                footer: response.message ===
                                    ('رصيدك غير كاف لفتح هذا الرقم،عليك بتعبئت رصيدك أولاً.' || response.message === @json(__('dashboard.insufficient_balance_unlock_phone'))) ?
                                    '<a href="/supplier-panel/wallet">{{ __('dashboard.recharge_balance') }}</a>' :
                                    undefined,
                                confirmButtonText: @json(__("dashboard.ok"))
                            });
                        } else {
                            Swal.fire({
                                title: @json(__("dashboard.updated_success")),
                                text: @json(__("dashboard.phone_unlocked_success")),
                                icon: "success",
                                confirmButtonText: @json(__("dashboard.ok"))
                            }).then(() => {
                                location.reload(); // إعادة تحميل الصفحة بعد النجاح
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: @json(__("dashboard.error")),
                            text: @json(__("dashboard.error")) + ": " + xhr.responseText,
                            icon: "error",
                            confirmButtonText: @json(__("dashboard.ok"))
                        });
                    }
                });
            }
        });
    }

    // function unlock_phone_number(order_id) {
    //     if (!confirm("هل أنت متأكد من أنك تريد فتح رقم الهاتف؟")) {
    //         return;
    //     }

    //     $.ajax({
    //         url: '/supplier-panel/unlock-phone-number/' + order_id,
    //         method: 'POST',
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // جلب التوكن من الميتا
    //         },
    //         success: function (response) {
    //             alert('تم فتح رقم الهاتف بنجاح!');
    //             location.reload(); // إعادة تحميل الصفحة بعد النجاح
    //         },
    //         error: function (xhr, status, error) {
    //             alert('حدث خطأ أثناء فتح رقم الهاتف: ' + xhr.responseText);
    //             console.error(error);
    //         }
    //     });
    // }
</script>
