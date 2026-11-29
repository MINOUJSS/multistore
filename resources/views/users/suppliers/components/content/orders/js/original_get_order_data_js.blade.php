<script>
    document.addEventListener("DOMContentLoaded", function() {
        // get_wilaya_data(8);
        // document.querySelectorAll(".view-order").forEach(button => {
        //     button.addEventListener("click", function () {
        //         let orderId = this.getAttribute("data-order-id");

        //         fetch(`/supplier-panel/order/${orderId}`)
        //             .then(response => response.json())
        //             .then(order => {
        //                 // تحديث معلومات الطلب
        //                 document.getElementById("order-number").textContent = `#${order.order_number}`;
        //                 document.getElementById("customer-name").textContent = order.customer_name;
        //                 if (order.phone_visiblity) {
        //                     document.getElementById("customer-phone").textContent = order.phone;
        //                 } else {
        //                     document.getElementById("customer-phone").innerHTML = '<img src="/asset/v1/users/dashboard/img/other/lock.png" alt="phone" style="cursor: pointer;" />';
        //                 }
        //                 // document.getElementById("customer-phone").textContent = order.phone;
        //                 document.getElementById("customer-email").textContent = order.email ?? @json(__('dashboard.not_available'));
        //                 document.getElementById("shipping-address").textContent = order.shipping_address;
        //                 document.getElementById("shipping-city").textContent = order.city;
        //                 document.getElementById("shipping-zipcode").textContent = order.zipcode ?? @json(__('dashboard.not_available'));
        //                 // document.getElementById("subtotal-price").textContent = `${order.total_price} {{ __('dashboard.currency_dzd') }}`;
        //                 document.getElementById("shipping-cost").textContent = `${order.shipping_cost} {{ __('dashboard.currency_dzd') }}`;
        //                 document.getElementById("discount").textContent = `${order.discount} {{ __('dashboard.currency_dzd') }}`;
        //                 document.getElementById("total-price").textContent = `${order.total_price} {{ __('dashboard.currency_dzd') }}`;

        //                 // تحديث قائمة المنتجات داخل الطلب
        //                 let orderItemsTable = document.getElementById("order-items");
        //                 orderItemsTable.innerHTML = ""; // تفريغ الجدول قبل الإضافة
        //                 let sub_totle=0;
        //                 order.items.forEach(item => {
        //                     if(item.product.activediscount==null)
        //                     {
        //                         sub_totle+=item.quantity * item.unit_price;
        //                     }
        //                     else
        //                     {
        //                         sub_totle+=item.quantity * item.product.activediscount.discount_amount;
        //                     }
        //                 // let activeDiscount=item.product.activediscount ? item.product.activediscount.discount_amount : '0';
        //                 let productName = item.product ? item.product.name : @json(__('dashboard.not_available'));
        //                 let variationColor = item.variation ? item.variation.color : @json(__('dashboard.unspecified'));
        //                 let variationSize = item.variation ? item.variation.size : @json(__('dashboard.no_size'));
        //                 let variationWeight = item.variation ? item.variation.weight : @json(__('dashboard.no_weight'));
        //                 let attributeDetails = item.attribute 
        //                     ? `${item.attribute.attribute ? item.attribute.attribute.name : @json(__('dashboard.no_attribute_name'))}: ${item.attribute.value}` 
        //                     : @json(__('dashboard.no_attributes'));

        //                 document.getElementById("subtotal-price").textContent = `${sub_totle} {{ __('dashboard.currency_dzd') }}`;
        //                 orderItemsTable.innerHTML += `
        //                     <tr>
        //                         <td>
        //                             ${productName} 
        //                             <br>  
        //                             <small>{{ __('dashboard.color') }} : ${item.variation ? `<div style="border:1px solid #000;width:20px;height:20px;background-color:${variationColor};display:inline-block;"></div>` : variationColor} - المقاس : ${variationSize} - الوزن : ${variationWeight}  - ${attributeDetails}</small>
        //                         </td> 
        //                         <td>${item.quantity}</td>
        //                         <td>${item.product.activediscount ? item.product.activediscount.discount_amount + ' {{ __('dashboard.currency_dzd') }}' : item.unit_price + ' {{ __('dashboard.currency_dzd') }}'}</td>
        //                         <td>${item.product.activediscount ? item.quantity * item.product.activediscount.discount_amount : item.quantity * item.unit_price} {{ __('dashboard.currency_dzd') }}</td>
        //                     </tr>
        //                 `;
        //             });


        //                 // فتح المودال
        //                 let modal = new bootstrap.Modal(document.getElementById("viewOrderModal"));
        //                 modal.show();
        //             })
        //             .catch(error => console.error("Error fetching order details:", error));
        //     });
        // });
    });
    //delete order item
    function deleteOrderItem(order_id, item_id) {
        //delete form data base
        fetch('/supplier-panel/delete-order-item/' + item_id)
            .then(response => response.json())
            .then(data => {

            })
        //
        setTimeout(() => {
            //-----------
            // تعديل السعر الإجالي للطلب
            let orderId = order_id;

            fetch(`/supplier-panel/order/${orderId}`)
                .then(response => response.json())
                .then(order => {
                    document.getElementById("shipping-cost").textContent = `${order.shipping_cost} {{ __('dashboard.currency_dzd') }}`;
                    document.getElementById("discount").textContent = `${order.discount} {{ __('dashboard.currency_dzd') }}`;
                    document.getElementById("total-price").textContent = `${order.total_price} {{ __('dashboard.currency_dzd') }}`;

                    // تحديث قائمة المنتجات داخل الطلب
                    let orderItemsTable = document.getElementById("order-items");
                    orderItemsTable.innerHTML = ""; // تفريغ الجدول قبل الإضافة
                    let sub_totle = 0;
                    order.items.forEach(item => {
                        if (item.product.activediscount == null) {
                            sub_totle += item.quantity * item.unit_price;
                        } else {
                            sub_totle += item.quantity * item.product.activediscount
                                .discount_amount;
                        }
                        // let activeDiscount=item.product.activediscount ? item.product.activediscount.discount_amount : '0';
                        let productName = item.product ? item.product.name : @json(__('dashboard.not_available'));
                        let variationColor = item.variation ? item.variation.color : @json(__('dashboard.unspecified'));
                        let variationSize = item.variation ? item.variation.size : @json(__('dashboard.no_size'));
                        let variationWeight = item.variation ? item.variation.weight : @json(__('dashboard.no_weight'));
                        let attributeDetails = item.attribute ?
                            `${item.attribute.attribute ? item.attribute.attribute.name : @json(__('dashboard.no_attribute_name'))}: ${item.attribute.value}` :
                            @json(__('dashboard.no_attributes'));

                        document.getElementById("subtotal-price").textContent = `${sub_totle} {{ __('dashboard.currency_dzd') }}`;
                        orderItemsTable.innerHTML += `
                        <tr id="order-item-${item.id}">
                            <td>
                                ${productName} 
                                <br>  
                                <small>{{ __('dashboard.color') }} : ${item.variation ? `<div style="border:1px solid #000;width:20px;height:20px;background-color:${variationColor};display:inline-block;"></div>` : variationColor} - ${attributeDetails}</small>
                            </td> 
                            <td>${item.quantity}</td>
                            <td>${item.product.activediscount ? item.product.activediscount.discount_amount + ' {{ __('dashboard.currency_dzd') }}' : item.unit_price + ' {{ __('dashboard.currency_dzd') }}'}</td>
                            <td class="text-center">
  ${order.items.length <= 1 ? '' : `<span class="badge rounded-pill bg-danger cursor-pointer" onclick="deleteOrderItem(${orderId}, ${item.id})">{{ __('dashboard.delete') }}</span>`}
</td>
                            <td>${item.product.activediscount ? item.quantity * item.product.activediscount.discount_amount : item.quantity * item.unit_price} {{ __('dashboard.currency_dzd') }}</td>                            
                        </tr>
                    `;
                    });

                })
                .catch(error => console.error("Error fetching order details:", error));
            // احذف المنتج من قائمة المنتجات
            document.getElementById("order-item-" + item_id).remove();

            //----------
        }, 2000);
    }
    //get wilaya data
    function print_wilaya_name(id) {
        fetch('/supplier-panel/get-wilaya-data/' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById("shipping-city").textContent = data.ar_name;
            })
            .catch(error => console.error('Error fetching wilaya data:', error));


    }

    //function to get order details
    function view_order(order_id) {
        let orderId = order_id;

        fetch(`/supplier-panel/order/${orderId}`)
            .then(response => response.json())
            .then(order => {
                // تحديث معلومات الطلب
                document.getElementById("order-number").textContent = `#${order.order_number}`;
                document.getElementById("customer-name").textContent = order.customer_name;
                if (order.phone_visiblity) {
                    document.getElementById("customer-phone").textContent = order.phone;
                } else {
                    document.getElementById("customer-phone").innerHTML =
                        '<img src="/asset/v1/users/dashboard/img/other/lock.png" alt="phone" style="cursor: pointer;" />';
                }
                // document.getElementById("customer-phone").textContent = order.phone;
                document.getElementById("customer-email").textContent = order.email ?? @json(__('dashboard.not_available'));
                document.getElementById("shipping-address").textContent = order.shipping_address;
                // document.getElementById("shipping-city").textContent = order.wilaya_id;
                print_wilaya_name(order.wilaya_id);
                document.getElementById("shipping-zipcode").textContent = order.wilaya_id ?? @json(__('dashboard.not_available'));
                document.getElementById("customer-note").textContent = order.note ?? @json(__('dashboard.not_available'));
                // document.getElementById("subtotal-price").textContent = `${order.total_price} {{ __('dashboard.currency_dzd') }}`;
                document.getElementById("shipping-cost").textContent = `${order.shipping_cost} {{ __('dashboard.currency_dzd') }}`;
                document.getElementById("discount").textContent = `${order.discount} {{ __('dashboard.currency_dzd') }}`;
                document.getElementById("total-price").textContent = `${order.total_price} {{ __('dashboard.currency_dzd') }}`;

                // تحديث قائمة المنتجات داخل الطلب
                let orderItemsTable = document.getElementById("order-items");
                orderItemsTable.innerHTML = ""; // تفريغ الجدول قبل الإضافة
                let sub_totle = 0;
                order.items.forEach(item => {
                    if (item.product.activediscount == null) {
                        sub_totle += item.quantity * item.unit_price;
                    } else {
                        sub_totle += item.quantity * item.product.activediscount.discount_amount;
                    }
                    // let activeDiscount=item.product.activediscount ? item.product.activediscount.discount_amount : '0';
                    let productName = item.product ? item.product.name : @json(__('dashboard.not_available'));
                    let variationColor = item.variation ? item.variation.color : @json(__('dashboard.unspecified'));
                    let variationSize = item.variation ? item.variation.size : @json(__('dashboard.no_size'));
                    let variationWeight = item.variation ? item.variation.weight : @json(__('dashboard.no_weight'));
                    let attributeDetails = item.attribute ?
                        `${item.attribute.attribute ? item.attribute.attribute.name : @json(__('dashboard.no_attribute_name'))}: ${item.attribute.value}` :
                        @json(__('dashboard.no_attributes'));

                    document.getElementById("subtotal-price").textContent = `${sub_totle} {{ __('dashboard.currency_dzd') }}`;
                    orderItemsTable.innerHTML += `
                        <tr id="order-item-${item.id}">
                            <td>
                                ${productName} 
                                <br>  
                                <small>{{ __('dashboard.color') }} : ${item.variation ? `<div style="border:1px solid #000;width:20px;height:20px;background-color:${variationColor};display:inline-block;"></div>` : variationColor} - ${attributeDetails}</small>
                            </td> 
                            <td>${item.quantity}</td>
                            <td>${item.product.activediscount ? item.product.activediscount.discount_amount + ' {{ __('dashboard.currency_dzd') }}' : item.unit_price + ' {{ __('dashboard.currency_dzd') }}'}</td>
                            <td class="text-center">
  ${order.items.length <= 1 ? '' : `<span class="badge rounded-pill bg-danger cursor-pointer" onclick="deleteOrderItem(${orderId}, ${item.id})">{{ __('dashboard.delete') }}</span>`}
</td>
                            <td>${item.product.activediscount ? item.quantity * item.product.activediscount.discount_amount : item.quantity * item.unit_price} {{ __('dashboard.currency_dzd') }}</td>                            
                        </tr>
                    `;
                });


                // فتح المودال
                let modal = new bootstrap.Modal(document.getElementById("viewOrderModal"));
                modal.show();
            })
            .catch(error => console.error("Error fetching order details:", error));
    }
</script>
