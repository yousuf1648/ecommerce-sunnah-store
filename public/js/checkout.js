jQuery(document).ready(function ($) {
    function num(v) {
        return parseFloat(v) || 0;
    }

    function money(n) {
        return Math.round(n).toLocaleString('en-US');
    }

    // Recalculate totals and show/hide the advance payment box
    function recalc() {
        var paymentMethod = $('input[name="payment_method"]:checked').val();
        var area = $('#shipping').val();
        var shipping = area ? num($('#' + area).val()) : 0;
        var subTotal = num($('#sub_total').val());
        var discount = Math.min(num($('#discount').val()), subTotal);
        var cashAdvance = num($('#cash_on_advance').val());
        var grandTotal = subTotal + shipping - discount;

        $('#grand_total').text(money(grandTotal));
        $('#discount_show').text(money(discount));
        $('#discount_row').toggle(discount > 0);

        var advance = paymentMethod === 'Online' ? grandTotal : cashAdvance;
        $('#product_advance').text(money(advance));

        var needAdvance = advance > 0;
        $('#online_payment').toggleClass('d-block', needAdvance).toggleClass('d-none', !needAdvance);
        $('#advance_method, #ac_no, #adv_trans_id').prop('required', needAdvance);
    }

    $('#shipping').on('change', recalc);
    $('input[type=radio][name=payment_method]').on('change', recalc);

    $('#apply_coupon').on('click', function (event) {
        event.preventDefault();
        var $btn = $(this);
        var coupon = $.trim($('#coupon').val());
        if (!coupon) {
            if (window.ffToast) window.ffToast('error', 'Coupon code লিখুন।');
            return;
        }

        $btn.prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: '/coupon-ajax-price',
            data: {
                coupon: coupon,
                _token: $('meta[name="csrf-token"]').attr('content')
            }
        }).done(function (data) {
            var discount = num(data);
            $('#discount').val(discount);
            recalc();
            if (window.ffToast) {
                if (discount > 0) {
                    window.ffToast('success', 'Coupon প্রয়োগ হয়েছে: ' + money(discount) + '৳ ছাড়।');
                } else {
                    window.ffToast('error', 'Coupon সঠিক নয় বা এই product-এ প্রযোজ্য নয়।');
                }
            }
        }).fail(function () {
            if (window.ffToast) window.ffToast('error', 'Coupon যাচাই করা যায়নি, আবার চেষ্টা করুন।');
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });

    // Apply the server's cart to the summary table; empty cart leaves the checkout page
    function syncCheckout(res) {
        if (!res || res.count < 1) {
            window.location = '/';
            return;
        }
        $('#ff-co-count').text(res.count);
        $('#sub_total').val(res.subtotal);
        $('#sub_total_show').text(money(res.subtotal));
        // Coupon may no longer fit the cart: check it again
        if (num($('#discount').val()) > 0) {
            $('#discount').val(0);
            $('#apply_coupon').trigger('click');
        }
        recalc();
    }

    // Remove a product from the order summary without reloading
    $(document).on('click', '.ff-checkout-remove', function (e) {
        e.preventDefault();
        var $link = $(this);
        var $row = $link.closest('tr');
        $row.css({ opacity: '.5', pointerEvents: 'none' });

        $.ajax({
            url: $link.attr('href'),
            type: 'GET',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            cache: false
        }).done(function (res) {
            $row.fadeOut(150, function () {
                $row.remove();
                if (window.ffApplyCart) window.ffApplyCart(res);
                syncCheckout(res);
            });
            if (window.ffToast) window.ffToast('success', res.message);
        }).fail(function () {
            window.location = $link.attr('href'); // fall back to the normal page flow
        });
    });

    // Item removed from the mini cart while on checkout: reload so the table matches
    $(document).on('ff:cart-updated', function (e, res) {
        if (res && res.count !== $('.ff-co-item').length) {
            window.location.reload();
        }
    });

    recalc();
});
