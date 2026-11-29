<script>
    $(document).ready(function() {
    function filterProducts() {
        let category = $("#categoryFilter").val();
        let status = $("#statusFilter").val();
        let search = $("#searchFilter").val();

        $.ajax({
            url: "/supplier-panel/filter-products", 
            method: "GET",
            data: {
                category: category,
                status: status,
                search: search
            },
            beforeSend: function() {
                $("#productList").html('<tr><td colspan="10" class="text-center">' + @json(__('dashboard.loading_data')) + '</td></tr>');
            },
            success: function(response) {
                $("#productList").html(response);
            },
            error: function(xhr) {
                console.log("An error occurred:", xhr.responseText);
            }
        });
    }

    
    $("#categoryFilter, #statusFilter, #searchFilter").on("change keyup", function() {
        filterProducts();
    });

    
    $("#searchBtn").on("click", function() {
        filterProducts();
    });
});

</script>