/*!
    * Start Bootstrap - SB Admin v6.0.0 (https://startbootstrap.com/templates/sb-admin)
    * Copyright 2013-2020 Start Bootstrap
    * Licensed under MIT (https://github.com/BlackrockDigital/startbootstrap-sb-admin/blob/master/LICENSE)
    */
    (function($) {
    "use strict";

    // Add active state to sidbar nav links
    var path = window.location.href; // because the 'href' property of the DOM element is the absolute path
        $("#layoutSidenav_nav .sb-sidenav a.nav-link").each(function() {
            if (this.href === path) {
                $(this).addClass("active");
            }
        });

    // Toggle the side navigation
    $("#sidebarToggle").on("click", function(e) {
        e.preventDefault();
        $("body").toggleClass("sb-sidenav-toggled");
    });

    // -------payment method change------
$('#payment_method').on('change', function(event) {
    event.preventDefault();
    /* Act on the event */
    var method = $('#payment_method').val();
    if (method=='Bank Transfer') {
        $('#bank_trasfer').addClass('d-block');
        $('#bank_trasfer').removeClass('d-none');

        $('#bank_name').prop("required", true);
        $('#branch').prop("required", true);
        $('#account_name').prop("required", true);
    } else {
        $('#bank_trasfer').addClass('d-none');
        $('#bank_trasfer').removeClass('d-block');

        $('#bank_name').prop("required", false);
        $('#branch').prop("required", false);
        $('#account_name').prop("required", false);
    }
});

// --------copy link--------------
$(".copy_link").hover(function () {
        var code = $(this).data('code');
        // alert(code)
        $("#tooltip_content_"+code).css('display', 'block');
    }, function () {
        var code = $(this).data('code');
        $("#tooltip_content_"+code).css('display', 'none');
        $("#tooltip_content_"+code).html('Copy link')
        $(this).css('cursor','auto');
    }
);

})(jQuery);

function affiliate_link_copy(id) {
	var text = $('#affiliate_link_'+id).attr('rel');
	var code = $('#affiliate_link_'+id).data('code');
	var elem = document.createElement("textarea");
	document.body.appendChild(elem);
	elem.value = text;
	elem.select();
	document.execCommand("copy");
	document.body.removeChild(elem);

	// Update Tooltip Text on click
	$("#tooltip_content_"+code).html('Copied!');
	$("#tooltip_content_"+code).css('display', 'block');
}
