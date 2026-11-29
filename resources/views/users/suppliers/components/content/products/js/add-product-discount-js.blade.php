<script>
    // on click on add_discount_product
    // $("#add_discount").click(function(e){
    //     e.preventDefault();
    function add_discount(){
        $("#add_discount").hide();
        var product_discount = document.getElementById("product_discount");
        var filesHtml = '<div id="discount_container" class="discount_container border position-relative p-3 mt-3 mb-3 row">' +
            '<div class="col-3">' +
            '<label for="discount_amount" class="form-label">{{ __('dashboard.new_price') }}</label>' +
            '<input value="0" id="discount_amount" name="discount_amount" type="number" class="form-control discount-required" onchange="calc_discount_percentage();" min="0">' +
            '<span class="text-danger error-discount_amount error-validation"></span>' +
            '</div>' +
            '<div class="col-3">' +
            '<label for="discount_percentage" class="form-label">{{ __('dashboard.discount_percentage') }}</label>' +
            '<input value="100" id="discount_percentage" name="discount_percentage" type="text" class="form-control discount-required" onchange="calc_discount_amount();" max="100">' +
            '<span class="text-danger error-discount_percentage error-validation"></span>' +
            '</div>' +
            '<div class="col-3">' +
            '<label for="discount_start_date" class="form-label">{{ __('dashboard.discount_start_date') }}</label>' +
            '<input name="discount_start_date" type="date" class="form-control discount-required" value="'+new Date().toISOString().split('T')[0]+'">' +
            '<span class="text-danger error-discount_start_date error-validation"></span>' +
            '</div>' +
            '<div class="col-3">' +
            '<label for="discount_end_date" class="form-label">{{ __('dashboard.discount_end_date') }}</label>' +
            '<input name="discount_end_date" type="date" class="form-control discount-required" value="'+new Date().toISOString().split('T')[0]+'">' +
            '<span class="text-danger error-discount_end_date error-validation"></span>' +
            '</div>' +
            '<div class="form-check form-switch">' +
            '<input class="form-check-input" name="discount_status" type="checkbox" checked>' +
            '<label class="form-check-label" for="flexSwitchCheckChecked">{{ __('dashboard.enabled') }}</label>' +
            '</div>' +
            '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger p-2 remove_discount" style="width:30px;cursor:pointer">X</span>' +
            '</div>';
        $(product_discount).append(filesHtml);
    };
    //});
        // On click remove_discount
        $(product_discount).on('click', '.remove_discount', function (e) {
            e.preventDefault();
            $("#add_discount").show();
            $(this).closest('.discount_container').remove();
        });
        
        function remove_discount_form_data(id) {
            if (!id) {
                console.error("Error: Discount ID not provided.");
                return;
            }

            
            $(".discount_container").remove();
            
            
            $.ajax({
                url: '/supplier-panel/product/discount/delete/' + id, 
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content') 
                },
                success: function(response) {
                    console.log(response.message);
                    $("#add_discount").show();
                },
                error: function(xhr) {
                    console.error("Error deleting discount:", xhr.responseText);
                }
            });
        }

        // calc_discount_percentage
        function calc_discount_percentage()
        {
            var oldPrice = parseFloat($("#inputPrice").val());
            var newPrice = parseFloat($("#discount_amount").val());

        if (!isNaN(oldPrice) && !isNaN(newPrice) && oldPrice > 0 && newPrice >= 0) {
            var discount = ((oldPrice - newPrice) / oldPrice) * 100;
            $("#discount_percentage").val(discount.toFixed(2)); 
        } else {
            $("#discount_percentage").val(""); 
        }
        }
        //calc_discount_amount
        function calc_discount_amount()
        {
            var oldPrice = parseFloat($("#inputPrice").val());
            var discount = parseFloat($("#discount_percentage").val());

        if (!isNaN(oldPrice) && !isNaN(discount) && oldPrice > 0 && discount >= 0 && discount <= 100) {
            var newPrice = oldPrice * (1 - (discount / 100));
            $("#discount_amount").val(newPrice.toFixed(2)); 
        } else {
            $("#discount_amount").val(""); 
        }
        }
  
</script>