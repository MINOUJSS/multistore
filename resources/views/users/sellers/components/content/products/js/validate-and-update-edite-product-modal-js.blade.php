<script>
    //on click on save btn
    $('#save').on('click', function(e){
            e.preventDefault();
            //get product description from editor
            var content = quill.root.innerHTML;
            //set content empty
            if ($.trim(content) === "<p><br></p>") {
            content = "";
            }
            document.getElementById('product_description').value=content;
            // Clear previous errors
            $('.error-validation').text('');
            // Validate variations
            var isValid = true;
            $(".variation-required").each(function () {
                if (!$(this).val()) {
                    isValid = false;
                    $(this).next(".text-danger").text(@json(__("dashboard.field_required")));
                }
            });

            // Validate discounts
            $(".discount-required").each(function () {
                if (!$(this).val()) {
                    isValid = false;
                    $(this).next(".text-danger").text(@json(__("dashboard.field_required")));
                }
            });
            // Get form data
            var product_id=document.getElementById('product_id').value;
            // //chek if edit_digital_file has file
            // if (document.getElementById('edit_digital_file').files.length != 0) {
            //     //update the file
            //     updatethefile(product_id);
            // }

            //get form data
            var formData = new FormData($('#editForm')[0]); 
            // Show loader and disable save button
        $('#save').prop('disabled', true).text(@json(__("dashboard.saving")));
            // Send AJAX request
            // if (isValid) {
            $.ajax({
                url: '/seller-panel/product/update/'+product_id,
                type: 'POST',
                data: formData,
                processData: false, 
                contentType: false, 
                success: function (response) {
                    console.log(response);
                    $('#editModal').modal('hide');
                    //refresh page
                    location.reload(true);
                    //alert success message
                    Swal.fire({
                            icon: 'success', // Type of alert (success, error, info, warning)
                            title: @json(__('dashboard.product_edited_success')), // Title of the alert
                            // text: 'تم تعديل المنتج بنجاح، يمكنك الآن العودة إلى الصفحة الرئيسية.', // Text under the title
                            showConfirmButton: true, // Whether to show the confirm button
                            confirmButtonText: @json(__('dashboard.ok')), // Text of the confirm button
                            confirmButtonColor: '#a40c72', // Color of the confirm button
                        });

                    //end alert success
                },
                error: function (xhr) {
                    $('#save').prop('disabled', false).text(@json(__('dashboard.save')));
                    console.log(xhr.responseText);
                    // var errorsDiv = document.getElementById('editFormErrors');
                    if (xhr.status === 422) {
                        // Display validation errors under inputs and in SweetAlert
                        var errors = xhr.responseJSON.errors;
                        var errorList = '';
                        console.log(errors);

                        // Reset previous inline errors
                        $('.text-danger[class*="error-"]').text('');

                        $.each(errors, function (key, value) {
                            $('.error-' + key).text(value[0]);
                            errorList += '<li style="margin-bottom: 6px;">' + value[0] + '</li>';
                        });

                        Swal.fire({
                            icon: 'error',
                            title: @json(__('dashboard.fix_errors_alert_title')),
                            html: '<div class="text-start" style="max-height: 250px; overflow-y: auto; padding: 12px 16px; background: #fff5f5; border-radius: 8px; border: 1px solid #fed7d7; direction: rtl;">' +
                                  '<ul style="margin: 0; padding-right: 20px; color: #c53030; font-size: 0.95rem; line-height: 1.6;">' + errorList + '</ul>' +
                                  '</div>',
                            confirmButtonText: @json(__('dashboard.ok')),
                            confirmButtonColor: '#a40c72',
                            customClass: {
                                popup: 'rounded-4 shadow-lg'
                            }
                        });

                    } else {
                            $('#editModal').modal('hide');
                            Swal.fire({
                                    icon: 'error', // Type of alert (error, success, warning, info)
                                    title: @json(__('dashboard.error_occurred')), // Title of the alert
                                    text: @json(__('dashboard.cannot_update_product_try_again')), // Additional text
                                    showConfirmButton: true, // Whether to show the confirm button
                                    confirmButtonText: @json(__('dashboard.ok')), // Text of the confirm button
                                    confirmButtonColor: '#a40c72', // Color of the confirm button
                                });
                                //refresh page
                                // location.reload(true);
                        }
                }
            });

        });
</script>