<script>
    $('#save_atrribute').on('click', function(e) {
        var attribute = document.getElementById('attribute_name').value;
        var formData = new FormData($('#attributeForm')[0]);
        if(attribute!='')
        {
            //send the attribute to save with ajax request
            $.ajax({
                url:'/supplier-panel/attributes/create',
                type: "POST",
                data: formData,
                processData: false, 
                contentType: false,
                success: function(response) {
                    console.log(response);
                    //alert success message
                    Swal.fire({
                            icon: 'success', // Type of alert (success, error, info, warning)
                            title: @json(__("dashboard.attribute_added_success")), // Title of the alert
                            // text: 'تم تعديل المنتج بنجاح، يمكنك الآن العودة إلى الصفحة الرئيسية.', // Text under the title
                            showConfirmButton: true, // Whether to show the confirm button
                            confirmButtonText: @json(__("dashboard.ok")), // Text of the confirm button
                            confirmButtonColor: '#a40c72', // Color of the confirm button
                        });
                    
                },
                error: function(xhr) {
                    console.log(xhr.responseJSON);
                },
            });
        }else
        {
            alert(@json(__('dashboard.must_enter_attribute_name')))
        }
    });
    //functions

</script>