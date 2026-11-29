<script>
    function block_customer(order_id) {
        $.ajax({
            url: `/supplier-panel/customer-block-list/is-blocked/${order_id}`, // Adjust the route as needed
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            },
            success: function(response) {
                if (response.status == 'blocked') {
                    Swal.fire({
                        title: @json(__("dashboard.confirm_unblock_customer")),
                        text: @json(__("dashboard.unblock_customer_desc")),
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: @json(__("dashboard.yes_unblock")),
                        cancelButtonText: @json(__("dashboard.cancel"))
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: `/supplier-panel/customer-block-list/create/${order_id}`, // Adjust the route as needed
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                        "content")
                                },
                                success: function(response) {
                                    if (response.status == 'blocked') {
                                        Swal.fire({
                                            title: @json(__("dashboard.customer_blocked_title")),
                                            text: @json(__("dashboard.customer_blocked_success")),
                                            icon: "success",
                                            confirmButtonText: @json(__("dashboard.ok"))
                                        }).then(() => {
                                            location
                                        .reload(); // Reload page after successful deletion
                                        });
                                    } else {
                                        Swal.fire({
                                            title: @json(__("dashboard.customer_unblocked_title")),
                                            text: @json(__("dashboard.customer_unblocked_success")),
                                            icon: "success",
                                            confirmButtonText: @json(__("dashboard.ok"))
                                        }).then(() => {
                                            location
                                        .reload(); // Reload page after successful deletion
                                        });
                                    }


                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        title: @json(__("dashboard.error")),
                                        text: @json(__("dashboard.error_blocking_customer")) + ": " + xhr
                                            .responseText,
                                        icon: "error",
                                        confirmButtonText: @json(__("dashboard.ok"))
                                    });
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: @json(__("dashboard.confirm_block_customer")),
                        text: @json(__("dashboard.block_customer_desc")),
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: @json(__("dashboard.yes_block")),
                        cancelButtonText: @json(__("dashboard.cancel"))
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: `/supplier-panel/customer-block-list/create/${order_id}`, // Adjust the route as needed
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                        "content")
                                },
                                success: function(response) {
                                    if (response.status == 'blocked') {
                                        Swal.fire({
                                            title: @json(__("dashboard.customer_blocked_title")),
                                            text: @json(__("dashboard.customer_blocked_success")),
                                            icon: "success",
                                            confirmButtonText: @json(__("dashboard.ok"))
                                        }).then(() => {
                                            location
                                        .reload(); // Reload page after successful deletion
                                        });
                                    } else {
                                        Swal.fire({
                                            title: @json(__("dashboard.customer_unblocked_title")),
                                            text: @json(__("dashboard.customer_unblocked_success")),
                                            icon: "success",
                                            confirmButtonText: @json(__("dashboard.ok"))
                                        }).then(() => {
                                            location
                                        .reload(); // Reload page after successful deletion
                                        });
                                    }


                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        title: @json(__("dashboard.error")),
                                        text: @json(__("dashboard.error_blocking_customer")) + ": " + xhr
                                            .responseText,
                                        icon: "error",
                                        confirmButtonText: @json(__("dashboard.ok"))
                                    });
                                }
                            });
                        }
                    });
                }


            },
            error: function(xhr) {
                Swal.fire({
                    title: @json(__("dashboard.error")),
                    text: @json(__("dashboard.error_blocking_customer")) + ": " + xhr.responseText,
                    icon: "error",
                    confirmButtonText: @json(__("dashboard.ok"))
                });
            }
        });
        // Swal.fire({
        //     title: @json(__("dashboard.confirm_block_customer")),
        //     text: @json(__("dashboard.block_customer_desc")),
        //     icon: "warning",
        //     showCancelButton: true,
        //     confirmButtonColor: "#d33",
        //     cancelButtonColor: "#3085d6",
        //     confirmButtonText: @json(__("dashboard.yes_block")),
        //     cancelButtonText: @json(__("dashboard.cancel"))
        // }).then((result) => {
        //     if (result.isConfirmed) {
        //         $.ajax({
        //             url: `/supplier-panel/customer-block-list/create/${order_id}`, // Adjust the route as needed
        //             method: "POST",
        //             headers: {
        //                 "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        //             },
        //             success: function (response) {
        //                 if(response.status =='blocked')
        //                 {
        //                                  Swal.fire({
        //                     title: @json(__("dashboard.customer_blocked_title")),
        //                     text: @json(__("dashboard.customer_blocked_success")),
        //                     icon: "success",
        //                     confirmButtonText: @json(__("dashboard.ok"))
        //                     }).then(() => {
        //                     location.reload(); // Reload page after successful deletion
        //                 });  
        //                 }else
        //                 {
        //                     Swal.fire({
        //                     title: @json(__("dashboard.customer_unblocked_title")),
        //                     text: @json(__("dashboard.customer_unblocked_success")),
        //                     icon: "success",
        //                     confirmButtonText: @json(__("dashboard.ok"))
        //                     }).then(() => {
        //                     location.reload(); // Reload page after successful deletion
        //                 }); 
        //                 }


        //             },
        //             error: function (xhr) {
        //                 Swal.fire({
        //                     title: @json(__("dashboard.error")),
        //                     text: @json(__("dashboard.error_blocking_customer")) + ": " + xhr.responseText,
        //                     icon: "error",
        //                     confirmButtonText: @json(__("dashboard.ok"))
        //                 });
        //             }
        //         });
        //     }
        // });
    }
</script>
