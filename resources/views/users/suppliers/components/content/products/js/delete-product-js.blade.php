<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectAllCheckbox = document.getElementById("selectAllProducts");
    const bulkDeleteBtn = document.getElementById("bulkDeleteBtn");
    const selectedCountSpan = document.getElementById("selectedCount");

    
    function updateBulkDeleteState() {
        const checkedBoxes = document.querySelectorAll(".product-checkbox:checked");
        const totalBoxes = document.querySelectorAll(".product-checkbox");
        const count = checkedBoxes.length;

        if (selectedCountSpan) {
            selectedCountSpan.textContent = count;
        }

        if (count > 0) {
            bulkDeleteBtn.classList.remove("d-none");
        } else {
            bulkDeleteBtn.classList.add("d-none");
        }

        if (selectAllCheckbox && totalBoxes.length > 0) {
            selectAllCheckbox.checked = (checkedBoxes.length === totalBoxes.length);
        }
    }

    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener("change", function () {
            const isChecked = this.checked;
            document.querySelectorAll(".product-checkbox").forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateBulkDeleteState();
        });
    }

    
    document.addEventListener("change", function (e) {
        if (e.target && e.target.classList.contains("product-checkbox")) {
            updateBulkDeleteState();
        }
    });

    
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".delete-product");
        if (btn) {
            let productId = btn.getAttribute("data-id") || btn.value;

            Swal.fire({
                title: @json(__("dashboard.confirm_dialog_title")),
                text: @json(__("dashboard.confirm_delete_product")),
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: @json(__("dashboard.yes_delete")),
                cancelButtonText: @json(__("dashboard.cancel"))
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/supplier-panel/product/delete/${productId}`, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        }
                    })
                    .then(response => {
                        return response.json().then(data => ({ ok: response.ok, data })).catch(() => ({ ok: false, data: { message: @json(__('dashboard.invalid_server_response')) } }));
                    })
                    .then(({ ok, data }) => {
                        if (ok && data.success) {
                            Swal.fire(@json(__("dashboard.deleted_success")), data.message || @json(__("dashboard.product_deleted_success")), "success");
                            location.reload();
                        } else {
                            Swal.fire(@json(__('dashboard.warning')), data.message || @json(__('dashboard.delete_problem')), "warning").then(() => {
                                location.reload();
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire(@json(__("dashboard.error")), @json(__('dashboard.server_connection_error')), "error");
                    });
                }
            });
        }
    });

    
    if (bulkDeleteBtn) {
        bulkDeleteBtn.addEventListener("click", function () {
            const checkedBoxes = document.querySelectorAll(".product-checkbox:checked");
            const selectedIds = Array.from(checkedBoxes).map(cb => cb.value);

            if (selectedIds.length === 0) return;

            Swal.fire({
                title: @json(__("dashboard.confirm_dialog_title")),
                text: @json(__('dashboard.confirm_delete_selected_products')),
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: @json(__("dashboard.yes_delete")),
                cancelButtonText: @json(__("dashboard.cancel"))
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("/supplier-panel/product/bulk-delete", {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        },
                        body: JSON.stringify({ ids: selectedIds })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire(@json(__("dashboard.deleted_success")), data.message || @json(__("dashboard.products_deleted_success")), "success");
                            location.reload();
                        } else {
                            Swal.fire(@json(__("dashboard.error")), data.message || @json(__('dashboard.bulk_delete_problem')), "error");
                        }
                    })
                    .catch(err => {
                        Swal.fire(@json(__("dashboard.error")), @json(__('dashboard.server_connection_error')), "error");
                    });
                }
            });
        });
    }
});
</script>