/* Falaq Food Inspired UI Interactions */
jQuery(document).ready(function ($) {
    // 1. Cart Drawer Toggle
    $(document).on('click', '.mc-toggler', function (e) {
        e.preventDefault();
        $('#m-cart').toggleClass('open');
    });

    // 2. Mobile Navigation Drawer Toggle
    $(document).on('click', '#nav-toggler, .ff-drawer-trigger', function (e) {
        e.preventDefault();
        $('#ff-mobile-drawer').addClass('open');
        $('#ff-mobile-drawer-backdrop').addClass('open');
    });

    $(document).on('click', '#ff-mobile-drawer-close, #ff-mobile-drawer-backdrop', function () {
        $('#ff-mobile-drawer').removeClass('open');
        $('#ff-mobile-drawer-backdrop').removeClass('open');
    });

    // 3. Mobile Filter Sidebar Toggle (#lc-toggle)
    $(document).on('click', '#lc-toggle', function (e) {
        e.preventDefault();
        $('#column-left').toggleClass('open');
    });

    // 4. Hero Slider
    var $slides = $('.home-slider .slide');
    if ($slides.length > 0) {
        var currentSlide = 0;
        var $dots = $('.ff-slider-dot');

        function showSlide(index) {
            currentSlide = (index + $slides.length) % $slides.length;
            $slides.removeClass('active-slide').eq(currentSlide).addClass('active-slide');
            $dots.removeClass('active').eq(currentSlide).addClass('active');
        }

        showSlide(0);

        $('.ff-slider-next').on('click', function () {
            showSlide(currentSlide + 1);
        });

        $('.ff-slider-prev').on('click', function () {
            showSlide(currentSlide - 1);
        });

        $dots.on('click', function () {
            showSlide($(this).data('slide'));
        });

        if ($slides.length > 1) {
            setInterval(function () {
                showSlide(currentSlide + 1);
            }, 5000);
        }
    }

    // 5. Cycling Search Placeholders (Falaq Food style)
    var $searchInput = $('#search_in');
    if ($searchInput.length) {
        var placeholders = [
            'Search organic products...',
            'Search pure honey, ghee, dates...',
            'Search nuts, seeds & spices...'
        ];
        var pIndex = 0;
        setInterval(function () {
            pIndex = (pIndex + 1) % placeholders.length;
            $searchInput.attr('placeholder', placeholders[pIndex]);
        }, 3000);
    }

    // 6. Close live search dropdown when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#search').length) {
            $('#search_data').html('');
        }
    });
});
