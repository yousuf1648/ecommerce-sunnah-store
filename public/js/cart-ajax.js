/* Cart AJAX: remove items (cart page + mini cart) and change quantity with +/- on the cart page */
(function ($) {
    'use strict';

    var csrf = $('meta[name="csrf-token"]').attr('content');
    var qtyTimers = {};

    // Toast at the top of the screen; toastr.js loads after this file, so look it up at call time
    function ffToast(type, message) {
        if (!window.toastr || !message) return;
        window.toastr[type](message, '', {
            positionClass: 'toast-top-right',
            closeButton: true,
            progressBar: true,
            newestOnTop: true,
            timeOut: 3000,
            extendedTimeOut: 1000
        });
    }
    window.ffToast = ffToast;

    // Refresh every cart widget on the page from a server response
    function applyCart(res) {
        if (!res) return;
        $('.ff-cart-count-pill').text(res.count);
        $('#cart .label').text(res.count + ' Items');
        $('#cart .counter').text('৳' + res.total);

        if (res.mini_cart) {
            var wasOpen = $('#m-cart').hasClass('open');
            $('#m-cart').replaceWith(res.mini_cart);
            if (wasOpen) $('#m-cart').addClass('open');
        }
        if (res.cart_page !== undefined && $('#ff-cart-content').length) {
            $('#ff-cart-content').html(res.cart_page);
        }
        $(document).trigger('ff:cart-updated', [res]);
    }
    window.ffApplyCart = applyCart;

    function busy($el, on) {
        $el.css({ opacity: on ? '.5' : '', pointerEvents: on ? 'none' : '' });
    }

    // Remove: cart page delete button and mini cart delete link
    $(document).on('click', '.ff-cart-remove-btn, #m-cart .remove', function (e) {
        e.preventDefault();
        var $link = $(this);
        var $row = $link.closest('tr, .item');
        busy($row, true);

        $.ajax({
            url: $link.attr('href'),
            type: 'GET',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            cache: false
        }).done(function (res) {
            $row.fadeOut(150, function () { applyCart(res); });
            ffToast('success', res.message);
        }).fail(function () {
            busy($row, false);
            window.location = $link.attr('href'); // fall back to the normal page flow
        });
    });

    function sendQty($stepper) {
        var code = $stepper.data('code');
        var $input = $stepper.find('.ff-cart-qty-input');
        var qty = Math.min(999, Math.max(1, parseInt($input.val(), 10) || 1));
        var $row = $stepper.closest('tr');
        busy($row, true);

        $.ajax({
            url: $('#ff-cart-content').data('qty-url'),
            type: 'POST',
            dataType: 'json',
            data: { _token: csrf, code: code, quantity: qty }
        }).done(function (res) {
            applyCart(res);
            ffToast('success', res.message);
        }).fail(function (xhr) {
            if (xhr.responseJSON) {
                applyCart(xhr.responseJSON);
                ffToast('error', xhr.responseJSON.message);
            } else {
                busy($row, false);
                ffToast('error', 'কার্ট আপডেট করা যায়নি, আবার চেষ্টা করুন।');
            }
        });
    }

    // Wait briefly so several quick clicks become one request
    function queueQty($stepper) {
        var code = $stepper.data('code');
        clearTimeout(qtyTimers[code]);
        qtyTimers[code] = setTimeout(function () { sendQty($stepper); }, 400);
    }

    $(document).on('click', '.ff-cart-step', function () {
        var $stepper = $(this).closest('.ff-cart-stepper');
        var $input = $stepper.find('.ff-cart-qty-input');
        var qty = (parseInt($input.val(), 10) || 1) + parseInt($(this).data('step'), 10);
        qty = Math.min(999, Math.max(1, qty));
        $input.val(qty);
        $stepper.find('[data-step="-1"]').prop('disabled', qty <= 1);
        queueQty($stepper);
    });

    $(document).on('change', '.ff-cart-qty-input', function () {
        queueQty($(this).closest('.ff-cart-stepper'));
    });

    // Enter in the qty box should not submit the old form
    $(document).on('keydown', '.ff-cart-qty-input', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $(this).trigger('change');
        }
    });
})(jQuery);
