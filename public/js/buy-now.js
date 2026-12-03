// $('#advance_method').on('change', function(event) {
// 	event.preventDefault();
// 	/* Act on the event */
// 	var advance_method = $("#advance_method").val();
// 	if (advance_method=="Bkash") {
// 		$('#account_details').hide('fast');
// 		$('#ac_no').removeAttr('required');
// 		$('#adv_trans_id').removeAttr('required');
// 	} else {
// 		$('#account_details').show('fast');
// 		$('#ac_no').prop('required',true);
// 		$('#adv_trans_id').prop('required',true);
// 	}
// });

jQuery(document).ready(function($) {
	$('#payment_method , #shipping_charge, #quick_qty').on('change keyup', function(event) {
		var payment_method = $("#payment_method").val();
		if (payment_method=="Cash") {
				var quick_price = $("#quick_price").val();
				var quick_qty = $("#quick_qty").val();
				var shipping_charge = $("#shipping_charge").val();
				var advance_rate = $("#advance_rate").val();

				var total = (quick_price * quick_qty)-(-shipping_charge);
				var advance = advance_rate * quick_qty;

			 	$("#quick_total").val(total);
			 	$("#quick_advance").val(advance);
			 	$("#product_advance").html(advance);

			 	if (advance>0) {
			 		$('#online_payment').addClass('d-block');
			 		$('#online_payment').removeClass('d-none');

			 		$('#advance_method').prop('required','true');
			 		$('#ac_no').prop('required', 'true');
			 		$('#adv_trans_id').prop('required','true');
			 	} else {
			 		$('#online_payment').addClass('d-none');
			 		$('#online_payment').removeClass('d-block');

			 		$('#advance_method').removeAttr('required');
			 		$('#ac_no').removeAttr('required');
			 		$('#adv_trans_id').removeAttr('required');
			 	}
		} else {
			var quick_price = $("#quick_price").val();
			var quick_qty = $("#quick_qty").val();
			var shipping_charge = $("#shipping_charge").val();

			var total = (quick_price * quick_qty)-(-shipping_charge);

		 	$("#quick_total").val(total);
		 	$("#quick_advance").val(total);
		 	$("#product_advance").html(total);

		 	$('#online_payment').addClass('d-block');
		 	$('#online_payment').removeClass('d-none');

		 	$('#advance_method').prop('required','true');
		 	$('#ac_no').prop('required', 'true');
		 	$('#adv_trans_id').prop('required','true');
		}
		
	});
});