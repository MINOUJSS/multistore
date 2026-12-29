<script>
$(document).ready(function() {
//alert(document.getElementById('livewier_qty').innerHTML); 
// Attach a change event to the select element

$('#inputWilaya').on('change', function () {
        // Get the selected value
        var wilaya_id = $(this).val();

        // Call your custom function
        fetchDayra(wilaya_id);
    });
    $('#inputDayra').on('change', function () {
        // Get the selected value
        var dayra_id = $(this).val();

        // Call your custom function
        fetchBaladia(dayra_id);
    });
});

//fetch dayra
function fetchDayra(wilaya_id)
{
    // Set CSRF token for Laravel
    $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
    //
    $.ajax({
           url: '/get-dayras/'+wilaya_id,
           method: 'POST',
           success: function (response) {
            //    console.log(response);
               $('#inputDayra').html(response);
               $('#inputBaladia').html('<option value="0" selected>{{ __("store.select_baladia") }}</option><option value="0">...</option>');
           },
           error: function (xhr) {
               console.log(xhr)
               var errors = xhr.responseJSON.errors;
               var errorMessage = '';
               for (var key in errors) {
                   errorMessage += errors[key][0] + '<br>';
               }
              console.log(errorMessage);
           }
       });
    
}
//fetch dayra
function fetchBaladia(dayra_id)
{
    var wilaya_id=document.getElementById('inputWilaya').value;
    var dayra_id=document.getElementById('inputDayra').value;
    var baladia_id=document.getElementById('inputBaladia').value;
    // Set CSRF token for Laravel
    $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
    //
    $.ajax({
                    url: '/get-baladias/'+dayra_id,
                    method: 'POST',
                    success: function (response) {
                        // console.log(response);
                        $('#inputBaladia').html(response);
                        get_additional_price(wilaya_id,dayra_id,baladia_id)
                    },
                    error: function (xhr) {
                        console.log(xhr)
                        var errors = xhr.responseJSON.errors;
                        var errorMessage = '';
                        for (var key in errors) {
                            errorMessage += errors[key][0] + '<br>';
                        }
                       console.log(errorMessage);
                    }
                });
    
}
window.activeProductOffer = null;
window.productBaseEffectiveUnitPrice = {{ (float) (supplier_product_has_discount($product->id) ? $product->activeDiscount->discount_amount : $product->price) }};
window.currentAttributeAdditionalPrice = 0;
window.lastWilayaShippingCost = 0;

function increment_qty(max_qty)  
{
    if (window.activeProductOffer) {
        clearSelectedProductOffer(false);
    }
    var unit_price = parseFloat(document.getElementById('unit_price').innerHTML);
   var qty = parseInt (document.getElementById('livewier_qty').innerHTML);
   if (qty < max_qty)
   {
    qty++;
   }
   document.getElementById('livewier_qty').innerHTML=qty;
   document.getElementById('cart_qty').value=qty;
   document.getElementById('sub_total').innerHTML=(qty*unit_price).toFixed(2);
}
function decrement_qty(min_qty)  
{
    if (window.activeProductOffer) {
        clearSelectedProductOffer(false);
    }
     var unit_price = parseFloat(document.getElementById('unit_price').innerHTML);
   var qty = parseInt (document.getElementById('livewier_qty').innerHTML);
   if (qty > min_qty)
   {
    qty--;
   }
   document.getElementById('livewier_qty').innerHTML=qty;
   document.getElementById('cart_qty').value=qty;
   document.getElementById('sub_total').innerHTML=(qty*unit_price).toFixed(2);
}

function computeActiveOfferSubtotal(offer, additionalPrice) {
    const baseUnit = window.productBaseEffectiveUnitPrice;
    const unitWithAttr = Math.max(0, baseUnit + additionalPrice);
    const buyQty = Math.max(1, parseInt(offer.buyQty || 1));
    const freeQty = Math.max(0, parseInt(offer.freeQty || 0));
    let subtotal = unitWithAttr * buyQty;
    let savings = 0;

    if (offer.offerType === 'buy_x_get_y') {
        subtotal = unitWithAttr * buyQty;
        savings = unitWithAttr * freeQty;
    } else if (offer.offerType === 'fixed_bundle') {
        const bundleBase = offer.bundlePrice !== '' && !isNaN(parseFloat(offer.bundlePrice))
            ? parseFloat(offer.bundlePrice)
            : (baseUnit * buyQty);
        subtotal = Math.max(0, bundleBase + (additionalPrice * buyQty));
        savings = Math.max(0, (unitWithAttr * buyQty) - subtotal);
    } else if (offer.offerType === 'percentage') {
        const pct = Math.max(0, Math.min(100, parseFloat(offer.discountValue || 0)));
        const raw = unitWithAttr * buyQty;
        savings = raw * (pct / 100);
        subtotal = Math.max(0, raw - savings);
    } else if (offer.offerType === 'fixed') {
        const raw = unitWithAttr * buyQty;
        savings = Math.min(raw, Math.max(0, parseFloat(offer.discountValue || 0)));
        subtotal = Math.max(0, raw - savings);
    }

    return { subtotal, savings };
}

function refreshOfferCardPrices(additionalPrice) {
    document.querySelectorAll('.product-offer-card').forEach(function(card) {
        const offerId = card.getAttribute('data-offer-id');
        const label = card.querySelector('.offer-card-total-label');
        if (!label) return;

        if (!offerId) {
            const minQty = parseInt(card.getAttribute('data-buy-qty') || 1);
            const total = (window.productBaseEffectiveUnitPrice + additionalPrice) * minQty;
            label.textContent = total.toFixed(2) + ' ' + @json(__('store.currency'));
        } else {
            const calc = computeActiveOfferSubtotal({
                offerType: card.getAttribute('data-offer-type'),
                buyQty: card.getAttribute('data-buy-qty'),
                freeQty: card.getAttribute('data-free-qty'),
                bundlePrice: card.getAttribute('data-bundle-price'),
                discountValue: card.getAttribute('data-discount-value')
            }, additionalPrice);
            label.textContent = calc.subtotal.toFixed(2) + ' ' + @json(__('store.currency'));
        }
    });
}

function clearSelectedProductOffer(resetQty = true) {
    window.activeProductOffer = null;
    const selectedOfferInput = document.getElementById('selected_offer_id');
    const cartOfferInput = document.getElementById('cart_offer_id');
    if (selectedOfferInput) selectedOfferInput.value = '';
    if (cartOfferInput) cartOfferInput.value = '';

    document.querySelectorAll('.product-offer-card').forEach(function(card) {
        const isDefault = !card.getAttribute('data-offer-id');
        card.classList.toggle('active-offer', isDefault);
        card.classList.toggle('border-primary', isDefault);
        card.classList.toggle('shadow-sm', isDefault);
        const icon = card.querySelector('.offer-check-icon');
        if (icon) {
            icon.className = isDefault
                ? 'fas fa-check-circle text-primary offer-check-icon'
                : 'far fa-circle text-muted offer-check-icon';
        }
    });

    const summaryRow = document.getElementById('offer_summary_row');
    const summaryHr = document.getElementById('offer_summary_hr');
    if (summaryRow) summaryRow.classList.add('d-none');
    if (summaryHr) summaryHr.classList.add('d-none');

    if (resetQty) {
        const defaultCard = document.querySelector('.product-offer-card[data-offer-id=""]');
        const minQty = defaultCard ? parseInt(defaultCard.getAttribute('data-buy-qty') || 1) : 1;
        document.getElementById('livewier_qty').innerHTML = minQty;
        document.getElementById('hidden_qty').value = minQty;
        document.getElementById('cart_qty').value = minQty;
        document.getElementById('qty').innerHTML = minQty;
    }

    const isProductFreeShipping = {{ $product->free_shipping === 'yes' ? 'true' : 'false' }};
    if (!isProductFreeShipping && window.lastWilayaShippingCost > 0) {
        const spEl = document.getElementById('shipping_price');
        if (spEl) spEl.innerHTML = window.lastWilayaShippingCost.toFixed(2);
    }
}

function selectProductOffer(cardEl) {
    const offerId = cardEl.getAttribute('data-offer-id');
    if (!offerId) {
        clearSelectedProductOffer(true);
        countTotalPrice();
        if (typeof $('#coupon').val === 'function' && $('#coupon').val() && $('#coupon').val().trim() !== '') {
            $('#coupon').trigger('keyup');
        }
        return;
    }

    document.querySelectorAll('.product-offer-card').forEach(function(card) {
        card.classList.remove('active-offer', 'border-primary', 'shadow-sm');
        const icon = card.querySelector('.offer-check-icon');
        if (icon) icon.className = 'far fa-circle text-muted offer-check-icon';
    });

    cardEl.classList.add('active-offer', 'border-primary', 'shadow-sm');
    const activeIcon = cardEl.querySelector('.offer-check-icon');
    if (activeIcon) activeIcon.className = 'fas fa-check-circle text-primary offer-check-icon';

    const offer = {
        id: offerId,
        offerType: cardEl.getAttribute('data-offer-type'),
        buyQty: parseInt(cardEl.getAttribute('data-buy-qty') || 1),
        freeQty: parseInt(cardEl.getAttribute('data-free-qty') || 0),
        deliveredQty: parseInt(cardEl.getAttribute('data-delivered-qty') || 1),
        bundlePrice: cardEl.getAttribute('data-bundle-price'),
        discountValue: cardEl.getAttribute('data-discount-value'),
        freeShipping: cardEl.getAttribute('data-free-shipping') === '1',
        title: cardEl.getAttribute('data-offer-title') || '',
        giftName: cardEl.getAttribute('data-gift-name') || ''
    };
    window.activeProductOffer = offer;

    const selectedOfferInput = document.getElementById('selected_offer_id');
    const cartOfferInput = document.getElementById('cart_offer_id');
    if (selectedOfferInput) selectedOfferInput.value = offer.id;
    if (cartOfferInput) cartOfferInput.value = offer.id;

    document.getElementById('livewier_qty').innerHTML = offer.deliveredQty;
    document.getElementById('hidden_qty').value = offer.deliveredQty;
    document.getElementById('cart_qty').value = offer.deliveredQty;
    document.getElementById('qty').innerHTML = offer.deliveredQty;

    const spEl = document.getElementById('shipping_price');
    const showSpEl = document.getElementById('show_shipping_price');
    if (offer.freeShipping) {
        if (spEl) spEl.innerHTML = '0.00';
        if (showSpEl) showSpEl.innerHTML = @json(__('store.free_shipping'));
    } else if (window.lastWilayaShippingCost > 0) {
        if (spEl) spEl.innerHTML = window.lastWilayaShippingCost.toFixed(2);
    }

    countTotalPrice();
    if (typeof $('#coupon').val === 'function' && $('#coupon').val() && $('#coupon').val().trim() !== '') {
        $('#coupon').trigger('keyup');
    }
}

function countTotalPrice()
{
    var totalPriceVlue =0;
    var totalPrice =document.getElementById('total_price');
    var b_qty =document.getElementById('qty');
    var hidden_qty=document.getElementById('hidden_qty');
    var sub_total=document.getElementById('sub_total');
    qty=parseInt(document.getElementById('livewier_qty').innerHTML);
    b_qty.innerHTML=qty;
    hidden_qty.value=qty;
    var product_price=parseFloat(document.getElementById('product_price').innerHTML) || 0;
    var shipping=parseFloat(document.getElementById('shipping_price').innerHTML) || 0;
    var discount=parseFloat(document.getElementById('discount').innerHTML) || 0;
    var computedSubtotal = qty * product_price;

    if (window.activeProductOffer) {
        const calc = computeActiveOfferSubtotal(window.activeProductOffer, window.currentAttributeAdditionalPrice);
        computedSubtotal = calc.subtotal;
        if (window.activeProductOffer.freeShipping) {
            shipping = 0;
            document.getElementById('shipping_price').innerHTML = '0.00';
        }

        const summaryRow = document.getElementById('offer_summary_row');
        const summaryHr = document.getElementById('offer_summary_hr');
        const summaryTitle = document.getElementById('offer_summary_title');
        const summaryGift = document.getElementById('offer_summary_gift');
        const summarySavings = document.getElementById('offer_summary_savings');
        if (summaryRow && summaryTitle && summarySavings) {
            summaryRow.classList.remove('d-none');
            if (summaryHr) summaryHr.classList.remove('d-none');
            summaryTitle.textContent = window.activeProductOffer.title;
            summarySavings.textContent = calc.savings > 0 ? '-' + calc.savings.toFixed(2) : '0.00';
            if (summaryGift) {
                if (window.activeProductOffer.giftName) {
                    summaryGift.textContent = @json(__('store.gift_included')) + ': ' + window.activeProductOffer.giftName;
                    summaryGift.classList.remove('d-none');
                } else {
                    summaryGift.classList.add('d-none');
                }
            }
        }
    }

    sub_total.innerHTML = computedSubtotal.toFixed(2);
    totalPriceVlue = Math.max(0, (computedSubtotal + shipping) - discount).toFixed(2);
    totalPrice.innerHTML = totalPriceVlue + ' <sup>{{ __("store.currency") }}</sup>';
    totalPrice.setAttribute('data-totalprice', totalPriceVlue);
}
//
function selectOption(option) {
        // إزالة التمييز من جميع البطاقات
        document.querySelectorAll('.option-card').forEach(card => {
            card.classList.remove('border-primary', 'shadow-sm');
        });

        // إضافة التمييز للعنصر المختار
        document.getElementById(`card_${option}`).classList.add('border-primary', 'shadow-sm');

        // تحديد الراديو المختار
        document.getElementById(`to_${option}`).checked = true;
    }

    // تعيين التمييز عند تحميل الصفحة بناءً على القيمة المحفوظة
    document.addEventListener("DOMContentLoaded", function() {
        let selected = document.querySelector('input[name="shipping_and_point"]:checked').value;
        selectOption(selected);
    });
    //
    @if($product->free_shipping==='no')
    async function show_shipping_prices(wilaya_id) {
    try {
        // إرسال الطلب وجلب بيانات الأسعار
        let response = await $.post('/get-shipping-prices/' + wilaya_id, {
            _token: $('meta[name="csrf-token"]').attr('content') // تضمين CSRF
        });

        // التحقق من أن البيانات المسترجعة صحيحة
        if (!response || !response.prices) {
            console.error("لم يتم العثور على بيانات الأسعار.");
            return;
        }

        let { to_home_price, stop_desck_price, additional_price } = response.prices;


        // تحديث أسعار التوصيل
        window.lastWilayaShippingCost = parseFloat(to_home_price) || 0;
        $('#to_home_price').html(`${to_home_price} `);
        if (!window.activeProductOffer || !window.activeProductOffer.freeShipping) {
            $('#shipping_price').html(`${to_home_price} `);
            $('#show_shipping_price').html(`${to_home_price} <sup>{{ __("store.currency") }}</sup>`);
        }
        $('#to_desck_price').html(`${stop_desck_price} `);

        // تحديث السعر الإجمالي
        countTotalPrice();

        // تحديد التوصيل للمنزل تلقائيًا
        selectOption('home');

        // عرض محتوى التوصيل
        let shipping_box = document.getElementById('shipping_method');
        if (shipping_box) {
            shipping_box.style.display = 'block';
        }

    } catch (error) {
        console.error("حدث خطأ أثناء جلب بيانات الشحن:", error);
    }
}
@endif
    // function show_shipping_prices(wilaya_id) {
    //     //الإستعلام عن أسعار التوصيل في هذه الولاية
    //     // Set CSRF token for Laravel
    //                 $.ajaxSetup({
    //                             headers: {
    //                                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //                             }
    //                         });
    //                 //
    //                 $.ajax({
    //                 url: '/get-shipping-prices/'+wilaya_id,
    //                 method: 'POST',
    //                 success: function (response) {
    //                     var prices=response.prices;
    //                     var to_home=prices.to_home_price;
    //                     var to_desck=prices.stop_desck_price;
    //                     var additionel_price=prices.additional_price;
    //                     // var to_home_html = (Number(to_home) + Number(additionel_price));
    //                     var to_home_html = to_home;
    //                     var to_desck_html=to_desck;
    //                     // console.log(prices);
    //                     $('#to_home_price').html(to_home_html);
    //                     $('#show_shipping_price').html(to_home_html+' <sup>د.ج</sup>');
    //                     $('#shipping_price').html(to_home_html);
    //                     $('#to_desck_price').html(to_desck_html);
 
    //                     countTotalPrice();
    //                     //select to_home automatiquely
    //                     selectOption('home');
    //                     // $('#inputBaladia').html('<option selected>إختر البلدية...</option><option>...</option>');
    //                 },
    //                 error: function (xhr) {
    //                     console.log(xhr);
    //                 //     var errors = xhr.responseJSON.errors;
    //                 //     var errorMessage = '';
    //                 //     for (var key in errors) {
    //                 //         errorMessage += errors[key][0] + '<br>';
    //                 //     }
    //                 //    console.log(errorMessage);
    //                 }
    //             });
    //     //عرض محتوى التوصيل
    // let shipping_box = document.getElementById('shipping_method');
    // if (shipping_box) {
    //     shipping_box.style.display = 'block'; // إظهار العنصر
    // }
    // }
    //get additional price
    // function get_additional_price(wilaya_id,dayra_id,baladia_id)
    // {
    //     //الإستعلام عن أسعار التوصيل في هذه الولاية
    //     // Set CSRF token for Laravel
    //     $.ajaxSetup({
    //                             headers: {
    //                                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //                             }
    //                         });
    //                 //
    //                 $.ajax({
    //                 url: '/get-shipping-prices/'+wilaya_id,
    //                 method: 'POST',
    //                 success: function (response) {
    //                     var prices=response.prices;
    //                     var to_home=prices.to_home_price;
    //                     var to_desck=prices.stop_desck_price;
    //                     var additionel_price=prices.additional_price;
    //                     if(dayra_id==0 && baladia_id==0)
    //                     {
    //                         var to_home_html =parseFloat(to_home).toFixed(2);
    //                     }else
    //                     {
    //                         // var  to_home_html = (Number(to_home) + Number(additionel_price));
    //                         //------start-----------
    //                         get_wilaya_data(wilaya_id).then(function(wilaya_data) {
    //                         get_dayra_data(dayra_id).then(function(dayra_data) {
    //                         let dayra_name = dayra_data.dayra.ar_name;
    //                         let wilaya_name = wilaya_data.wilaya.ar_name; 
    //                         // console.log(wilaya_name,dayra_name);
    //                         if(wilaya_name === dayra_name)
    //                         {
    //                             var to_home_html = parseFloat(to_home).toFixed(2);
    //                             $('#to_home_price').html(to_home_html);
    //                             $('#show_shipping_price').html(to_home_html+' <sup>د.ج</sup>');
    //                             $('#shipping_price').html(to_home_html);
    //                             countTotalPrice();
    //                         }
    //                         else
    //                         {
    //                            var  to_home_html = parseFloat(parseFloat(to_home)+parseFloat(additionel_price)).toFixed(2);
    //                             $('#to_home_price').html(to_home_html);
    //                             $('#show_shipping_price').html(to_home_html+' <sup>د.ج</sup>');
    //                             $('#shipping_price').html(to_home_html); 
    //                             countTotalPrice();
    //                         }                  
    //                         }).catch(function(error) {
    //                             console.log("حدث خطأ:", error);
    //                         });
                                                    
    //                         }).catch(function(error) {
    //                             console.log("حدث خطأ:", error);
    //                         });
    //                         //--------end-----------
                           
    //                     }
    //                     var to_desck_html=to_desck;
    //                     // console.log(prices);
    //                     $('#to_home_price').html(to_home_html);
    //                     $('#show_shipping_price').html(to_home_html+' <sup>د.ج</sup>');
    //                     $('#shipping_price').html(to_home_html);
    //                     $('#to_desck_price').html(to_desck_html);
 
    //                     countTotalPrice();
    //                     //select to_home automatiquely
    //                     selectOption('home');
    //                     // $('#inputBaladia').html('<option selected>إختر البلدية...</option><option>...</option>');
    //                 },
    //                 error: function (xhr) {
    //                     console.log(xhr);
    //                 //     var errors = xhr.responseJSON.errors;
    //                 //     var errorMessage = '';
    //                 //     for (var key in errors) {
    //                 //         errorMessage += errors[key][0] + '<br>';
    //                 //     }
    //                 //    console.log(errorMessage);
    //                 }
    //             });
    // }
    @if($product->free_shipping==='no')
    async function get_additional_price(wilaya_id, dayra_id, baladia_id) {
    try {
        // إعداد التوكن لـ Laravel CSRF
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // جلب بيانات أسعار الشحن
        const response = await $.ajax({
            url: `/get-shipping-prices/${wilaya_id}`,
            method: 'POST'
        });

        let prices = response.prices;
        let to_home = parseFloat(prices.to_home_price);
        let to_desck = parseFloat(prices.stop_desck_price);
        let additionel_price = parseFloat(prices.additional_price);

        let to_home_html;

        if (dayra_id == 0 && baladia_id == 0) {
            to_home_html = to_home.toFixed(2);
        } else {
            try {
                let wilaya_data = await get_wilaya_data(wilaya_id);
                let dayra_data = await get_dayra_data(dayra_id);

                let wilaya_name = wilaya_data.wilaya.ar_name;
                let dayra_name = dayra_data.dayra.ar_name;

                // إذا كانت الولاية هي نفسها الدائرة، لا يتم إضافة سعر إضافي
                to_home_html = (wilaya_name === dayra_name) ? to_home.toFixed(2) :
                    (to_home + additionel_price).toFixed(2);
            } catch (error) {
                console.log("حدث خطأ أثناء جلب بيانات الولاية أو الدائرة:", error);
                to_home_html = (to_home + additionel_price).toFixed(2);
            }
        }

        // تحديث أسعار الشحن في الواجهة
        updatePrices(to_home_html, to_desck);

    } catch (error) {
        console.log("حدث خطأ أثناء جلب أسعار الشحن:", error);
    }
}
@endif

// تحديث الأسعار في واجهة المستخدم
function updatePrices(to_home_price, to_desck_price) {
    window.lastWilayaShippingCost = parseFloat(to_home_price) || 0;
    $('#to_home_price').html(to_home_price);
    if (!window.activeProductOffer || !window.activeProductOffer.freeShipping) {
        $('#show_shipping_price').html(`${to_home_price} <sup>{{ __("store.currency") }}</sup>`);
        $('#shipping_price').html(to_home_price);
    }
    $('#to_desck_price').html(to_desck_price.toFixed(2));

    countTotalPrice();
    selectOption('home'); // تحديد خيار التوصيل للمنزل تلقائيًا
}

    //show to desck price
    function show_to_desck_price()
    {
        var to_desck_price=document.getElementById('to_desck_price').innerHTML;
        window.lastWilayaShippingCost = parseFloat(to_desck_price) || 0;
        if (!window.activeProductOffer || !window.activeProductOffer.freeShipping) {
            $('#show_shipping_price').html('');
            $('#show_shipping_price').html(to_desck_price + ' <sup>{{ __("store.currency") }}</sup>');
            $('#shipping_price').html(to_desck_price);
        }
    }
    //show to home price
    function show_to_home_price()
    {
        var to_home_price=document.getElementById('to_home_price').innerHTML;
        window.lastWilayaShippingCost = parseFloat(to_home_price) || 0;
        if (!window.activeProductOffer || !window.activeProductOffer.freeShipping) {
            $('#show_shipping_price').html('');
            $('#show_shipping_price').html(to_home_price + ' <sup>{{ __("store.currency") }}</sup>');
            $('#shipping_price').html(to_home_price);
        }
    } 
    
    //get wilaya data
        function get_wilaya_data(wilaya_id) {
        return new Promise((resolve, reject) => {
            // Set CSRF token for Laravel
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '/get-wilaya-data/' + wilaya_id,
                method: 'POST',
                success: function(response) {
                    resolve(response); // إرجاع البيانات عند نجاح الطلب
                },
                error: function(xhr) {
                    reject(xhr); // إرجاع الخطأ عند فشل الطلب
                }
            });
        });
    }
    // function get_wilaya_data(wilaya_id)
    // {
    //     // Set CSRF token for Laravel
    //     $.ajaxSetup({
    //                 headers: {
    //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //                 }
    //             });
    //     //
    //     $.ajax({
    //     url: '/get-wilaya-data/'+wilaya_id,
    //     method: 'POST',
    //     success: function (response) {
    //     //    console.log(response);
          
    //     },
    //     error: function (xhr) {
    //         console.log(xhr);

    //     }
    //    });
    // }

    //get dayra data
    function get_dayra_data(dayra_id) {
        return new Promise((resolve, reject) => {
            // Set CSRF token for Laravel
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '/get-dayra-data/' + dayra_id,
                method: 'POST',
                success: function(response) {
                    resolve(response); // إرجاع البيانات عند نجاح الطلب
                },
                error: function(xhr) {
                    reject(xhr); // إرجاع الخطأ عند فشل الطلب
                }
            });
        });
    }
    // function get_dayra_data(dayra_id)
    // {
    //     // Set CSRF token for Laravel
    //     $.ajaxSetup({
    //                 headers: {
    //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //                 }
    //             });
    //     //
    //     $.ajax({
    //     url: '/get-dayra-data/'+dayra_id,
    //     method: 'POST',
    //     success: function (response) {
    //         console.log(response);
    //         // return response;
            
    //     },
    //     error: function (xhr) {
    //         console.log(xhr);

    //     }
    //    });
    // }
    function create_abandoned_order() {
    // الحصول على بيانات الفورم
    let formData = new FormData(document.getElementById("orderForm"));

    // إعداد `CSRF Token` لـ Laravel
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        }
    });

    // إرسال الطلب عبر `AJAX`
    $.ajax({
        url: "/order-abandoned", // تعديل الرابط حسب `Route` المناسب
        method: "POST",
        data: formData,
        processData: false, // عدم معالجة البيانات تلقائيًا
        contentType: false, // عدم تعيين نوع `Content-Type` تلقائيًا
        success: function (response) {
            console.log("تم تسجيل الطلب المتروك بنجاح", response);
        },
        error: function (xhr) {
            console.error("خطأ أثناء إنشاء الطلب المتروك:", xhr.responseText);
        }
    });
}
//
function get_varition_id($element)
{
    var varition_id = $($element).val();
    document.getElementById('variation_id').value=varition_id;
}
//
function get_attribute_id($element)
{
    var attribute_id = $($element).val();
    document.getElementById('attribute_id').value=attribute_id;
}

// Add additional price to product price
function add_additional_price_to_product_price(element) {
    // Get additional price (parse as float for arithmetic)
    var additionalPrice = parseFloat(element.getAttribute('data-aditional-price')) || 0;
    window.currentAttributeAdditionalPrice = additionalPrice;
    //get unit price
    var unit_price = parseFloat(element.getAttribute('data-unit-price')) || 0;
    
    // Get current product price (parse as float)
    var productPriceElement = document.getElementById('product_price');
    var bottomProductPriceElement = document.getElementById('unit_price');
    // var productPrice = parseFloat(productPriceElement.textContent) || 0;

    // Calculate new price (addition)
    var newPrice = window.productBaseEffectiveUnitPrice + additionalPrice;

    // Update the displayed price (format if needed)
    productPriceElement.textContent = newPrice.toFixed(2); // Shows 2 decimal places
    bottomProductPriceElement.textContent = newPrice.toFixed(2);
    refreshOfferCardPrices(additionalPrice);
    //
    countTotalPrice()
}

</script>