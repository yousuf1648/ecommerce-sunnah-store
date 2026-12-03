function wishlist_form_submit(id) {
    document.getElementById('wishlist_form_'+id).submit();
}

// for search
function get_product_title(title) {
  document.getElementById("search_in").value = title;
  document.getElementById("search_form").submit();

}


jQuery(document).ready(function($) {
	// for ajax search
	var timer;
	$('#search_in').keyup(function(){
	   // clear prior timeout
	   clearTimeout(timer);
	   // create new one
	   timer = setTimeout(search_now, 500)

	})

	function search_now() {
		var search = $("#search_in").val();
		$.ajax({
		  type:"POST",
		  url:"/ajax-search",
		  data:{
		        search: search,
		        _token: $("#token").val()
		      },
		  success:function(data) {
		    $("#search_data").html(data);
		    // console.log(data);
		  }


		});
	}

	$('.increment').click(function(event) {
		/* Act on the event */
		var qty = $('#input-quantity').val();
			$('#input-quantity').val(qty-(-1));
	});	

	$('.decrement').click(function(event) {
		/* Act on the event */
		var qty = $('#input-quantity').val();
			qty = qty-1;
		if (qty>0) {
			$('#input-quantity').val(qty);
		} else {
			$('#input-quantity').val(1);
		}
	});	

	var previousActiveTabIndex = 0;

    $(".tab-switcher").on('click', function (event) {
        var tabClicked = $(this).data("tab-index");

            if(tabClicked != previousActiveTabIndex) {
                $("#allTabsContainer .tab-container").each(function () {
                    if($(this).data("tab-index") == tabClicked) {
                        $(".tab-container").hide();
                        $(this).show();
                        previousActiveTabIndex = $(this).data("tab-index");
                        return;
                    }
                });
            }
    });

	// custom tab---------	
	$('#tabs li a').click(function() {
		var t = $(this).attr('id');
		$('#tabs li a').removeClass('active');
		$(this).addClass('active');

		$('.tab-content').removeClass('d-block');
		$('.tab-content').addClass('d-none');
		
		$('#'+t+'c').removeClass('d-none');
		$('#'+t+'c').addClass('d-block');
	});

	// --------copy link--------------
	$(".tooltip").hover(function () {
		$(".tooltip_content").css('display', 'block');
	}, function () {
		$(".tooltip_content").css('display', 'none');
		$(".tooltip_content").html('Copy link')
		$(this).css('cursor','auto');
	}
	);

	// ----chat option-----------
	$('#chat_open').click(function (e) { 
		e.preventDefault();
		$('.chat_option').addClass('d-none');
		$('.chat_option').removeClass('d-block');
		
		$('.chat_social').addClass('d-block');
		$('.chat_social').removeClass('d-none');
	});

	$('#chat_close').click(function (e) { 
		e.preventDefault();
		$('.chat_social').addClass('d-none');
		$('.chat_social').removeClass('d-block');
		
		$('.chat_option').addClass('d-block');
		$('.chat_option').removeClass('d-none');
	});
	
	$('#chat_text_remove').click(function (e) { 
		e.preventDefault();
		$('#chat_text').addClass('d-none');
	});
	// ----chat option end-----------

});

// ------for poup model----
// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
} 
  
function affiliate_link_copy(id) {
	var text = $('#affiliate_link_'+id).attr('rel');
	var elem = document.createElement("textarea");
	document.body.appendChild(elem);
	elem.value = text;
	elem.select();
	document.execCommand("copy");
	document.body.removeChild(elem);

	// Update Tooltip Text on click
	$(".tooltip_content").html('Copied!');
	$(".tooltip_content").css('display', 'block');
}



