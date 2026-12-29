<script>
       //drop zone functions
    
    
    function edit_previewDigitalFile(event) {
        let file = event.target.files[0];
        
        if (file) {
            let preview = document.getElementById('edit_digitalPreview');
            preview.innerHTML = `
                <div class="text-center">
                    <i class="fa fa-file fa-2x"></i>
                    <p>${file.name}</p>
                    <small>${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                </div>
            `;
        }
    }
    function edit_browsDigitalFile() {
        document.getElementById('edit_digital_file').click();
    }
    // تغيير نوع المنتج
        function toggleEditProductType(value) {

            if (value === 'digital') {

                // إخفاء العناصر الخاصة بالمنتجات الفيزيائية
                $('#edit_inputQty').closest('.col-md-6').hide();
                $('#edit_free_shipping').closest('.col-md-3').hide();
                $('#edit_inputCost').closest('.col-md-6').hide();
                $('#edit_attribute_color_section').hide();
                $('#edit_offers_section').hide();
                $('#edit_inputCondition').closest('.col-md-6').hide();

                // إخفاء حقل الحالة (اختياري)
                $('#edit_inputProductType').closest('.col-md-6').show(); // نتركه ظاهر لأنه يحتوي digital
                $('#edit_digital_file_section').show();

                // تعيين القيم تلقائياً
                $('#edit_inputQty').val(0);
                $('#edit_free_shipping').prop('checked', false);

            } else {

                // إظهار العناصر الخاصة بالمنتجات الفيزيائية
                $('#edit_inputQty').closest('.col-md-6').show();
                $('#edit_inputCost').closest('.col-md-6').show();
                $('#edit_free_shipping').closest('.col-md-3').show();
                $('#edit_attribute_color_section').show();
                $('#edit_offers_section').show();
                $('#edit_inputCondition').closest('.col-md-6').show();

                //
                $('#edit_digital_file_section').hide();

                // إعادة القيم الافتراضية (اختياري)
                $('#edit_inputQty').val('');
                $('#edit_free_shipping').prop('checked', true);
            }
        }
        // عند التغيير
        $('#edit_inputProductType').on('change', function () {
            let value = $(this).val();
            toggleEditProductType(value);
        });

        
    let activeSellerEditRequest = null;

    //on click on edit button
    $(document).on('click', '.editproduct', function() {

        //clear varitions from
    
        //clear discount from

        //get product id
        var p_id = $(this).val();
        // Clear previous errors
        $('.error-validation').text('');
        $('#editFormErrors').html('');

        if (activeSellerEditRequest && activeSellerEditRequest.readyState !== 4) {
            activeSellerEditRequest.abort();
        }

        //get product data
        // Set CSRF token for Laravel
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        activeSellerEditRequest = $.ajax({
            type: 'GET',
            url: '/seller-panel/product/edit/' + p_id,
            beforeSend: function() {
                $('#editModalLoader').removeClass('d-none');
                $('#editForm').addClass('d-none');
                $('#editModal #save').prop('disabled', true);
            },
            success: function(response) {
                //detecte if product is digital or not
                var product_type =response.product.product_type; ;
                toggleEditProductType(product_type);

                //------------------------------------------------
                const editPond = initDigitalFilePond(
                    '#editDigitalFile',
                    '#edit_digital_temp_id'
                );
                //------------------------------------------------

                // معالجة بيانات وحالة الملف الرقمي الحالي للمنتج
                if (product_type === 'digital') {
                    let fileInfo = response.digital_file_info;
                    if (fileInfo && fileInfo.has_file && fileInfo.file_exists) {
                        $('#edit_digital_file_info_box').show();
                        $('#edit_digital_file_missing_box').hide();
                        $('#edit_digital_status_badge')
                            .removeClass('bg-danger-subtle text-danger border-danger-subtle')
                            .addClass('bg-success-subtle text-success border-success-subtle')
                            .html('<i class="fa-solid fa-check-circle me-1"></i> ' + @json(__('dashboard.available_on_server')));

                        $('#edit_digital_file_name').text(fileInfo.file_name || @json(__('dashboard.digital_file_default'))).attr('title', fileInfo.file_name || '');
                        $('#edit_digital_file_size').text(fileInfo.file_size || @json(__('dashboard.unknown_size')));
                        $('#edit_digital_file_type').text((fileInfo.file_ext || 'FILE').toUpperCase());

                        // عرض ديسك التخزين (Cloudflare R2 أو سيرفر محلي)
                        if (fileInfo.file_disk) {
                            $('#edit_digital_file_disk_name').text(fileInfo.file_disk);
                            if (fileInfo.file_disk.includes('R2')) {
                                $('#edit_digital_file_disk_icon').attr('class', 'fa-solid fa-cloud text-info me-1');
                                $('#edit_digital_file_disk').attr('class', 'badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 rounded-pill');
                            } else {
                                $('#edit_digital_file_disk_icon').attr('class', 'fa-solid fa-server text-secondary me-1');
                                $('#edit_digital_file_disk').attr('class', 'badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5 rounded-pill');
                            }
                            $('#edit_digital_file_disk_separator').show();
                            $('#edit_digital_file_disk').show();
                        } else {
                            $('#edit_digital_file_disk_separator').hide();
                            $('#edit_digital_file_disk').hide();
                        }

                        // تخصيص الأيقونة واللون المناسب لنوع الملف
                        let ext = (fileInfo.file_ext || '').toLowerCase();
                        let iconClass = 'fa-solid fa-file fa-2x text-secondary';
                        if (['pdf'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-pdf fa-2x text-danger';
                        } else if (['zip', 'rar', '7z', 'tar', 'gz'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-zipper fa-2x text-warning';
                        } else if (['doc', 'docx'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-word fa-2x text-primary';
                        } else if (['xls', 'xlsx', 'csv'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-excel fa-2x text-success';
                        } else if (['mp4', 'mov', 'avi', 'mkv', 'webm'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-video fa-2x text-info';
                        } else if (['mp3', 'wav', 'ogg', 'm4a'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-audio fa-2x text-primary';
                        } else if (['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-image fa-2x text-success';
                        } else if (['ppt', 'pptx'].includes(ext)) {
                            iconClass = 'fa-solid fa-file-powerpoint fa-2x text-warning';
                        }

                        $('#edit_digital_file_icon').attr('class', iconClass);
                        $('#edit_digital_file_download_btn')
                            .attr('href', fileInfo.download_url || '#')
                            .removeClass('disabled opacity-50');
                    } else {
                        $('#edit_digital_file_info_box').hide();
                        $('#edit_digital_file_missing_box').show();
                        $('#edit_digital_file_disk_separator').hide();
                        $('#edit_digital_file_disk').hide();
                        $('#edit_digital_status_badge')
                            .removeClass('bg-success-subtle text-success border-success-subtle')
                            .addClass('bg-danger-subtle text-danger border-danger-subtle')
                            .html('<i class="fa-solid fa-circle-xmark me-1"></i> ' + @json(__('dashboard.not_available_on_server')));
                        $('#edit_digital_file_download_btn')
                            .attr('href', '#')
                            .addClass('disabled opacity-50');
                    }
                }

                //product variation variables
                var product_variation = document.getElementById("product_variation");
                //end product variation variables
                // console.log(response);
                $('#product_id').val(response.product.id);
                $('#edit_inputProductType').val(response.product.product_type);
                $('#product_name').val(response.product.name);
                $("#p_cat_" + response.product.category_id).prop('selected', true);
                $("#edit_inputCost").val(response.product.cost);
                $("#inputPrice").val(response.product.price);
                $("#edit_inputQty").val(response.product.qty);
                $("#edit_inputMinQty").val(response.product.minimum_order_qty);
                //  console.log(response);
                if (response.product_review != null) {
                    $("#inputReview").val(response.product_review.rating);
                } else {
                    $("#inputReview").val(0);
                }

                $("#product_status_" + response.product.condition).prop('selected', true);

                if (response.product.free_shipping == "yes") {
                    $("#edit_free_shipping").prop('checked', true);
                } else {
                    $("#edit_free_shipping").prop('checked', false);
                }

                if (response.product.status == "active") {
                    $("#product_status").prop('checked', true);
                } else {
                    $("#product_status").prop('checked', false);
                }

                if (response.product.show_in_marketplace == "no") {
                    $("#edit_show_in_marketplace").prop('checked', false);
                } else {
                    $("#edit_show_in_marketplace").prop('checked', true);
                }

                $("#inputShortDescription").val(response.product.short_description);
                // $("#editor").val(response.product.short_description);
                quill.clipboard.dangerouslyPasteHTML(response.product.description);
                $("#product_description").val(response.product.description);
                var image_url = response.product.image;
                var protocol = window.location.protocol; // تحديد البروتوكول (http أو https)
                var hostname = window.location.hostname;
                // التحقق مما إذا كان الرابط يحتوي على البروتوكول بالفعل
                if (!image_url.startsWith('http://') && !image_url.startsWith('https://')) {
                    image_url = protocol + '//' + hostname + '/' + image_url;
                }
                $("#logoPreview").css('background-image', 'url("' + image_url + '")');
                //afficher les images de produit
                let image_html = '';
                response.product_images.forEach(e => {
                    image_html +=
                        `<div class="image"><img src="${e.image_path}" alt="image"><span onclick="delImageData(${e.id})">&times</span></div>`;
                });
                $("#images_container").html(image_html);
                //get product videos
                // ✅ الحصول على فيديوهات المنتج
                var product_videos = document.getElementById("product_video");
                $(product_videos).html(''); // مسح محتوى الفيديوهات الحالية

                response.product_videos.forEach(v => {
                    var youtubeClass = v.type === 'youtube' || v.type === 'vimeo' ? '' : 'd-none';
                    var localClass = v.type === 'local' ? '' : 'd-none';
                    var checked = v.is_active ? 'checked' : '';

                    var videoHtml = `
        <div class="video_container border position-relative p-3 mt-3 mb-3 row bg-light rounded shadow-sm">
            <input type="hidden" name="update_videos_id[]" value="${v.id}">
            
            <div class="col-md-4">
                <label class="form-label">{{ __('dashboard.video_title') }}</label>
                <input type="text" name="update_videos[title][]" class="form-control" value="${v.title ?? ''}" placeholder="{{ __('dashboard.video_title_placeholder') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('dashboard.video_type') }}</label>
                <select name="update_videos[type][]" class="form-select video-type-select">
                    <option value="youtube" ${v.type === 'youtube' ? 'selected' : ''}>YouTube</option>
                    <option value="vimeo" ${v.type === 'vimeo' ? 'selected' : ''}>Vimeo</option>
                    <!-- <option value="local" ${v.type === 'local' ? 'selected' : ''}>محلي (رفع ملف)</option>-->
                </select>
            </div>

            <div class="col-md-4 youtube-input ${youtubeClass}">
                <label class="form-label">{{ __('dashboard.video_url_youtube_vimeo') }}</label>
                <input type="url" name="update_videos[youtube_url][]" class="form-control" value="${v.youtube_url ?? ''}" placeholder="https://youtube.com/watch?v=xxxx || https://vimeo.com/xxxx">
            </div>

            <div class="col-md-4 local-input ${localClass}">
                <label class="form-label">{{ __('dashboard.video_file') }}</label>
                <input type="file" name="update_videos[file][]" accept="video/*" class="form-control">
                ${v.file_path ? `<small class="text-muted mt-1 d-block">{{ __('dashboard.current_file') }}: <a href="/storage/${v.file_path}" target="_blank">${v.file_path.split('/').pop()}</a></small>` : ''}
            </div>

            <div class="col-md-8">
                <label class="form-label">{{ __('dashboard.video_description') }}</label>
                <textarea name="update_videos[description][]" class="form-control" rows="2" placeholder="{{ __('dashboard.short_desc_placeholder') }}">${v.description ?? ''}</textarea>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check form-switch mt-4">
                    <input class="form-check-input" name="update_videos[is_active][]" type="checkbox" ${checked}>
                    <label class="form-check-label">{{ __('dashboard.enabled') }}</label>
                </div>
            </div>

            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger p-2 remove_video" 
                  style="width:30px;cursor:pointer" onclick="remove_video_form_data(${v.id})">X</span>
        </div>`;

                    $(product_videos).append(videoHtml);
                });
                //get product attributes
                // الحصول على خصائص المنتج
                var product_attribute = document.getElementById("product_attribute");
                $(product_attribute).html(''); // مسح محتوى العنصر
                response.product_attributes.forEach(e => {
                    var optionsHtml = response.seller_attributes.map(i =>
                        `<option value="${i.id}" ${i.id == e.attribute_id ? 'selected' : ''}>${i.name}</option>`
                    ).join(''); // استخدام map بدلاً من foreach وتجنب التكرار الخاطئ
                    var filesHtml = `
                <div id="attribute_container_${e.id}" class="attribute_container border position-relative p-3 mt-3 mb-3 row">
                    <input type="hidden" name="update_attribute_id[]" value="${e.id}">
                    <div class="col-6">
                        <label class="form-label">{{ __('dashboard.select_attribute') }}</label>
                        <select class="form-select select_attribute" name="update_product_attribute[]">
                            ${optionsHtml}
                        </select>
                    </div>
                    <div class="col-3">
                        <label class="form-label">{{ __('dashboard.attribute_value') }}</label>
                        <input value="${e.value}" class="form-control" type="text" name="update_attribute_value[]" required>
                    </div>
                    <div class="col-3">
                        <label class="form-label">{{ __('dashboard.extra_price') }}</label>
                        <input value="${e.additional_price}" class="form-control" type="number" min="0" name="update_attribute_add_price[]">
                    </div>
                    <div class="col-3">
                        <label class="form-label">{{ __('dashboard.quantity_in_stock') }}</label>
                        <input value="${e.stock_quantity}" class="form-control" type="number" min="0" name="update_attribute_stock_qty[]">
                    </div>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger p-2" 
                        style="width:30px;cursor:pointer" onclick="remove_attribute_form_data(${e.id})">X</span>
                </div>`;
                    $(product_attribute).append(filesHtml);
                });
                //get product variations
                $(product_variation).html(''); // مسح محتوى العنصر
                response.product_variations.forEach(e => {
                    var filesHtml = '<div id="variation_container_' + e.id +
                        '" class="variation_container border position-relative p-3 mt-3 mb-3 row">' +
                        '<div class="col-6">' +
                        '<input type="hidden" name="update_varition_id[]" value="' + e.id +
                        '">' +
                        '<label for="inputSku" class="form-label">{{ __('dashboard.product_color_variant_name') }}</label>' +
                        '<input type="text" class="form-control variation-required" name="update_product_sku[]" placeholder="{{ __('dashboard.example_sku_size') }}" value="' +
                        e.sku + '">' +
                        '<span class="text-danger error-product_sku_' + e.id +
                        ' error-validation"></span>' +
                        '</div>' +
                        '<div class="col-3">' +
                        '<label for="inputColor" class="form-label">{{ __('dashboard.product_color') }}</label>' +
                        '<input type="color" class="form-control form-control-color variation-required" name="update_product_color[]" value="' +
                        e.color + '">' +
                        '<span class="text-danger error-product_color_' + e.id +
                        ' error-validation"></span>' +
                        '</div>' +
                        // '<div class="col-3">' +
                        // '<label for="inputSize" class="form-label">المقاس المنتج</label>' +
                        // '<input type="text" name="update_product_size[]" class="form-control variation-required" value="'+e.size+'">' +
                        // '<span class="text-danger error-product_size_'+e.id+' error-validation"></span>' +
                        // '</div>' +
                        // '<div class="col-3">' +
                        // '<label for="inputWeight" class="form-label">وزن المنتج</label>' +
                        // '<input type="text" name="update_product_weight[]" class="form-control variation-required" value="'+e.weight+'">' +
                        // '<span class="text-danger error-product_weight_'+e.id+' error-validation"></span>' +
                        // '</div>' +
                        // '<div class="col-3">' +
                        // '<label for="inputAddPrice" class="form-label">السعر الإضافي</label>' +
                        // '<input type="number" min="0" name="update_product_variation_add_price[]" class="form-control variation-required" value="'+e.additional_price+'">' +
                        // '<span class="text-danger error-product_variation_add_price_'+e.id+' error-validation"></span>' +
                        // '</div>' +
                        '<div class="col-3">' +
                        '<label for="inputStock" class="form-label">{{ __('dashboard.quantity_in_stock') }}</label>' +
                        '<input type="number" min="0" name="update_product_variation_stock[]" class="form-control variation-required" value="' +
                        e.stock_quantity + '">' +
                        '<span class="text-danger error-product_variation_stock_' + e.id +
                        ' error-validation"></span>' +
                        '</div>' +
                        '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger p-2" style="width:30px;cursor:pointer" onclick="remove_recorded_variation(' +
                        e.id + ')">X</span>' +
                        '</div>';
                    $(product_variation).append(filesHtml);
                });
                //get product discount
                var product_discount = document.getElementById("product_discount");

                if (!product_discount) {
                    console.error("Element product_discount not found on page.");
                    return;
                }

                var discount = response.product_discount ||
                {}; // التأكد من وجود البيانات أو تعيين كائن فارغ لتجنب الأخطاء
                if (Object.keys(discount).length > 0) { // التحقق مما إذا كان هناك بيانات خصم

                    var discountHtml = `
                <div class="d-flex justify-content-center m-3">

                </div>
                <div id="discount_container" class="discount_container border position-relative p-3 mt-3 mb-3 row">
                    <div class="col-3">
                        <label for="discount_amount" class="form-label">{{ __('dashboard.new_price') }}</label>
                        <input value="${discount.discount_amount || ''}" id="discount_amount" 
                            name="discount_amount" type="number" class="form-control discount-required" 
                            onchange="calc_discount_percentage();" min="0">
                        <span class="text-danger error-discount_amount error-validation"></span>
                    </div>
                    <div class="col-3">
                        <label for="discount_percentage" class="form-label">{{ __('dashboard.discount_percentage') }}</label>
                        <input value="${discount.discount_percentage || ''}" id="discount_percentage" 
                            name="discount_percentage" type="text" class="form-control discount-required" 
                            onchange="calc_discount_amount();" max="100">
                        <span class="text-danger error-discount_percentage error-validation"></span>
                    </div>
                    <div class="col-3">
                        <label for="discount_start_date" class="form-label">{{ __('dashboard.discount_start_date') }}</label>
                        <input name="discount_start_date" type="date" class="form-control discount-required" 
                            value="${discount.start_date || ''}">
                        <span class="text-danger error-discount_start_date error-validation"></span>
                    </div>
                    <div class="col-3">
                        <label for="discount_end_date" class="form-label">{{ __('dashboard.discount_end_date') }}</label>
                        <input name="discount_end_date" type="date" class="form-control discount-required" 
                            value="${discount.end_date || ''}">
                        <span class="text-danger error-discount_end_date error-validation"></span>
                    </div>
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" name="discount_status" type="checkbox" 
                            ${discount.status === 'active' ? 'checked' : ''}>
                        <label class="form-check-label">{{ __('dashboard.enabled') }}</label>
                    </div>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger p-2" 
                        style="width:30px;cursor:pointer" onclick="remove_discount_form_data(${discount.id || 0});">X</span>
                </div>`;

                    console.log("Discount data found:", discount);
                    $(product_discount).html(discountHtml);
                    $("#add_discount").hide();
                } else {
                    console.warn("Discount data not found.");
                    $(product_discount).html('');
                    $("#add_discount").show();
                }

                if (typeof window.renderEditProductOffers === 'function') {
                    window.renderEditProductOffers(response.product_offers || []);
                }

                //define action route to submit the edit form
                var newRoute = '/seller-panel/product/update/' + p_id; // Define your new route
                $('#editForm').attr('action', newRoute);

                $('#editModalLoader').addClass('d-none');
                $('#editForm').removeClass('d-none');
                $('#editModal #save').prop('disabled', false);
            },
            error: function(xhr, status) {
                if (status === 'abort') {
                    return;
                }
                $('#editModalLoader').addClass('d-none');
                $('#editFormErrors').html('<div class="alert alert-danger mb-0">' + @json(__('dashboard.error')) + '</div>');
            }
        });

    });
</script>

