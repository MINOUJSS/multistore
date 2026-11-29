<script>
    document.addEventListener("DOMContentLoaded", function () {
        // استهداف جميع أزرار الحذف
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function () {
                let pixelId = this.getAttribute("data-id"); // جلب ID السجل
                let row = document.getElementById(`row-${pixelId}`); // استهداف الصف في الجدول
                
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
                        fetch(`{{ url('supplier-panel/apps/tiktok-pixel/delete') }}/${pixelId}`, {
                            method: "DELETE",
                            headers: {
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                                "X-Requested-With": "XMLHttpRequest"
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                row.remove(); // حذف الصف من الجدول
                                Swal.fire("{{ __('dashboard.deleted_title') }}", "{{ __('dashboard.setting_deleted_success') }}", "success");
                            
                                //تحديث الصفحة
                                location.reload();
                            
                            } else {
                                console.log(data);
                                Swal.fire("{{ __('dashboard.error_title') }}", "{{ __('dashboard.delete_error_try_again') }}", "error");
                            }
                        })
                        .catch(error => {
                            Swal.fire("{{ __('dashboard.error_title') }}", "{{ __('dashboard.server_connection_error') }}", "error");
                            console.error("Error during deletion:", error);
                        });
                    }
                });
            });
        });
    });
    </script>
    