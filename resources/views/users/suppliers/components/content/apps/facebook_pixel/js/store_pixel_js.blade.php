<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("AddFacebookPixelForm").addEventListener("submit", function (e) {
            e.preventDefault();

            let form = this;
            let formData = new FormData(form);

            // تنظيف الأخطاء السابقة
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');

            fetch("{{ route('supplier.app.store-facebook-pixel') }}", {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    "X-Requested-With": "XMLHttpRequest"
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // 🔹 Get the last index number and increment it
                let table = document.querySelector("tbody");
                let lastIndex = table.querySelectorAll("tr").length; // Count existing rows
                let newIndex = lastIndex + 1; // Increment for new row
                    // ✅ تحديث الجدول دون إعادة تحميل الصفحة
                    let newRow = `
                        <tr id="row-${data.data.id}">
                            <td>${newIndex}</td>
                            <td>${JSON.parse(data.data.data).pixel_id}</td>
                            <td><span class="badge ${data.data.status === 'active' ? 'bg-success' : 'bg-secondary'}">
                                ${data.data.status === 'active' ? '{{ __('dashboard.enabled') }}' : '{{ __('dashboard.disabled') }}'}</span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm edit-btn" data-id="${data.data.id}">
                                    <i class="fas fa-edit"></i> {{ __('dashboard.edit') }}
                                </button>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="${data.data.id}">
                                    <i class="fas fa-trash"></i> {{ __('dashboard.delete') }}
                                </button>
                            </td>
                        </tr>
                    `;
                    document.querySelector("tbody").insertAdjacentHTML("beforeend", newRow);

                    Swal.fire({
                        icon: "success",
                        title: "{{ __('dashboard.saved_successfully') }}",
                        text: data.message,
                        timer: 5000,
                        showConfirmButton: false
                    });

                    form.reset();
                    bootstrap.Modal.getInstance(document.getElementById('addPixelModal')).hide();
                    //تحديث الصفحة
                    location.reload();

                }else
            {
                //console.log(data);
                Swal.fire({
                    icon: "error",
                    title: "{{ __('dashboard.error_title') }}",
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: true
                });
                form.reset();
                bootstrap.Modal.getInstance(document.getElementById('addanalyticsModal')).hide();
            }
            })
            .catch(error => {
                console.error("Error during save:", error);
            });
        });
    });
</script>
