<script>
    // حذف الإعدادات
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("delete-btn")) {
            let sheetId = event.target.getAttribute("data-id");
            let row = document.getElementById(`row-${sheetId}`);

            Swal.fire({
                title: "{{ __('dashboard.confirm_delete_title') }}",
                text: "{{ __('dashboard.cannot_recover_record_after_delete') }}",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "{{ __('dashboard.confirm_delete_btn') }}",
                cancelButtonText: "{{ __('dashboard.cancel') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`{{ url('supplier-panel/apps/google-sheet/delete') }}/${sheetId}`, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            row.remove();
                            Swal.fire("{{ __('dashboard.deleted_title') }}", "{{ __('dashboard.setting_deleted_success') }}", "success");
                        
                             //تحديث الصفحة
                            location.reload();

                        } else {
                            Swal.fire("{{ __('dashboard.error_title') }}", "{{ __('dashboard.delete_error_try_again') }}", "error");
                        }
                    })
                    .catch(error => Swal.fire(@json(__('dashboard.error_title')), @json(__('dashboard.cannot_connect_server')), "error"));
                }
            });
        }
    });
</script>  