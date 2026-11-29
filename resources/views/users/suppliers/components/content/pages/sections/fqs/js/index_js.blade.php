<script>
$(document).ready(function() {
    // Initialize modals
    const addFaqModal = new bootstrap.Modal(document.getElementById('addFaqModal'));
    const editFaqModal = new bootstrap.Modal(document.getElementById('editFaqModal'));

    // Handle add button click
    $('#addFaqBtn').click(function() {
        $('#addFaqForm')[0].reset();
        $('.invalid-feedback').text('');
        $('.is-invalid').removeClass('is-invalid');
        addFaqModal.show();
    });

    // Handle edit button click
    $(document).on('click', '.edit-faq', function() {
        const faqId = $(this).data('id');
  
        $.ajax({
            url: `/supplier-panel/page/section/faqs/${faqId}/edit`,
            type: 'GET',
            success: function(response) {
                $('#edit_faq_id').val(response.id);
                $('#edit_question').val(response.question);
                $('#edit_answer').val(response.answer);
                $('#edit_order').val(response.order);
                $('#edit_status').val(response.status);
                
                $('.invalid-feedback').text('');
                $('.is-invalid').removeClass('is-invalid');
                editFaqModal.show();
            },
            error: function() {

                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.error_exclamation') }}',
                    text: '{{ __('dashboard.failed_load_faq_data') }}',
                    confirmButtonText: '{{ __('dashboard.ok_btn') }}'
                });
            }
        });
    });

    // Handle form submissions
    $('#addFaqForm').submit(function(e) {
        e.preventDefault();
        submitForm($(this), 'POST', '/supplier-panel/page/section/faqs');
    });

    $('#editFaqForm').submit(function(e) {
        e.preventDefault();
        const faqId = $('#edit_faq_id').val();
        submitForm($(this), 'PUT', `/supplier-panel/page/section/faqs/${faqId}/update`);
    });

    // Handle delete button click
    $(document).on('click', '.delete-faq', function() {
        const faqId = $(this).data('id');
        
        Swal.fire({
            title: '{{ __('dashboard.confirm_delete_title') }}',
            text: "{{ __('dashboard.cannot_revert_faq') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '{{ __('dashboard.confirm_delete_btn') }}',
            cancelButtonText: '{{ __('dashboard.cancel') }}'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/supplier-panel/page/section/faqs/${faqId}/delete`,
                    type: 'POST',
                    data: {
                        '_method': 'DELETE',
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('dashboard.deleted_success') }}',
                            text: response.message,
                            confirmButtonText: '{{ __('dashboard.ok_btn') }}'
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('dashboard.error_exclamation') }}',
                            text: '{{ __('dashboard.error_deleting_faq') }}',
                            confirmButtonText: '{{ __('dashboard.ok_btn') }}'
                        });
                    }
                });
            }
        });
    });

    // Generic form submission function
    function submitForm(form, method, url) {
        $.ajax({
            url: url,
            type: method,
            data: form.serialize(),
            success: function(response) {
                form[0].reset();
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').text('');
                
                if (form.attr('id') === 'addFaqForm') {
                    addFaqModal.hide();
                } else {
                    editFaqModal.hide();
                }
                
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.success_exclamation') }}',
                    text: response.message,
                    confirmButtonText: '{{ __('dashboard.ok_btn') }}'
                }).then(() => {
                    window.location.reload();
                });
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        const input = form.find(`[name="${key}"]`);
                        input.addClass('is-invalid');
                        input.next('.invalid-feedback').text(value[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __('dashboard.error_exclamation') }}',
                        text: '{{ __('dashboard.unexpected_error_occurred') }}',
                        confirmButtonText: '{{ __('dashboard.ok_btn') }}'
                    });
                }
            }
        });
    }
});
</script>