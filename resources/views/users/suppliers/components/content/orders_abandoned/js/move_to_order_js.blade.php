<script>
    $(document).ready(function () {
        $(document).on('click', '.move_to_order', function (e) {
            let order_id = $(this).data('order-id');
            $('#order_id_to_delete_btn').attr('data-order-id-to-delete', order_id);
            $.ajax({
                url: '/supplier-panel/order-abandoned/move-to-order',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    order_id: order_id
                },
                success: function (response) {
                     Swal.fire({
                        title: @json(__('dashboard.order_converted_success')),
                        text: @json(__('dashboard.order_converted_success')),
                        icon: "success",
                        confirmButtonText: @json(__('dashboard.ok'))
                    }).then(() => {
                        location.reload();
                    });
                }
            });
        });
    });
</script>
