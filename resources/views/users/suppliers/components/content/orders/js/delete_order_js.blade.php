<script>
function delete_supplier_order(order_id) {
    Swal.fire({
        title: @json(__('dashboard.confirm_dialog_title')),
        text: @json(__('dashboard.confirm_delete_text')),
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: @json(__('dashboard.yes_delete')),
        cancelButtonText: @json(__('dashboard.cancel'))
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/supplier-panel/order/delete/${order_id}`,
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function (response) {
                    Swal.fire({
                        title: @json(__('dashboard.deleted_success')),
                        text: @json(__('dashboard.deleted_success')),
                        icon: "success",
                        confirmButtonText: @json(__('dashboard.ok'))
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        title: @json(__('dashboard.error')),
                        text: @json(__('dashboard.error_deleting_order')) + xhr.responseText,
                        icon: "error",
                        confirmButtonText: @json(__('dashboard.ok'))
                    });
                }
            });
        }
    });
}
</script>
