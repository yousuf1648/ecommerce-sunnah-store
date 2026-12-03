jQuery(document).ready(function($) {
    $('#shipping').on('change', function(event) {
         var payment_method = $('input[name="payment_method"]:checked').val();
         var shipping = $('#shipping').val();
         if (shipping) {
             var shipping_charge = $('#'+shipping).val();
         } else {
             var shipping_charge = 0;
         }
         
         var discount = $("#discount").val();
         var cash_on_advance = $("#cash_on_advance").val();
         var sub_total = $("#sub_total").val();
         var gtotal = sub_total-(-shipping_charge)-discount;
         if (payment_method=="Cash") {
             $('#grand_total').html(gtotal);
             $('#product_advance').html(cash_on_advance);
 
             if (cash_on_advance>0) {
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
             $('#grand_total').html(gtotal);
             $('#product_advance').html(gtotal);
 
             $('#online_payment').addClass('d-block');
             $('#online_payment').removeClass('d-none');
 
             $('#advance_method').prop('required','true');
             $('#ac_no').prop('required', 'true');
             $('#adv_trans_id').prop('required','true');
         }
         
     });
 
     $('input[type=radio][name=payment_method]').change(function() {
         var payment_method = $('input[name="payment_method"]:checked').val();
         var shipping = $('#shipping').val();
         if (shipping) {
             var shipping_charge = $('#'+shipping).val();
         } else {
             var shipping_charge = 0;
         }
         var discount = $("#discount").val();
         var cash_on_advance = $("#cash_on_advance").val();
         var sub_total = $("#sub_total").val();
         var gtotal = sub_total-(-shipping_charge)-discount;
         if (payment_method=="Cash") {
             $('#grand_total').html(gtotal);
             $('#product_advance').html(cash_on_advance);
 
             if (cash_on_advance>0) {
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
             $('#grand_total').html(gtotal);
             $('#product_advance').html(gtotal);
 
             $('#online_payment').addClass('d-block');
             $('#online_payment').removeClass('d-none');
 
             $('#advance_method').prop('required','true');
             $('#ac_no').prop('required', 'true');
             $('#adv_trans_id').prop('required','true');
         }
 
     });
 
     $('#apply_coupon').click(function(event) {
       /* Act on the event */
       event.preventDefault();
       var coupon = $("#coupon").val();
       $.ajax({
         type:"POST",
         url:"/coupon-ajax-price",
         data:{
               coupon: coupon,
               _token: $("#token").val()
             },
         success:function(data) {
           $("#discount").val(data);
           var payment_method = $('input[name="payment_method"]:checked').val();
           var shipping = $('#shipping').val();
           if (shipping) {
               var shipping_charge = $('#'+shipping).val();
           } else {
               var shipping_charge = 0;
           }
           var discount = $("#discount").val();
           var cash_on_advance = $("#cash_on_advance").val();
           var sub_total = $("#sub_total").val();
           var gtotal = sub_total-(-shipping_charge)-discount;
           if (payment_method=="Cash") {
               $('#grand_total').html(gtotal);
               $('#product_advance').html(cash_on_advance);
 
               if (cash_on_advance>0) {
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
               $('#grand_total').html(gtotal);
               $('#product_advance').html(gtotal);
 
               $('#online_payment').addClass('d-block');
               $('#online_payment').removeClass('d-none');
 
               $('#advance_method').prop('required','true');
               $('#ac_no').prop('required', 'true');
               $('#adv_trans_id').prop('required','true');
           }
           console.log(data);
         }
       });
 
     });
 
 });