jQuery(document).ready(function($) {
    $('.varient').on('change', function () {
        var product_id = $('#pid').val();
        var vcode = product_id;
        $('.varient').each(function(index, item) {
            vcode += $(item).val();
        });
        
        $.ajax({
            type:"POST",
            url:"/vcode-to-ajax-price",
            data:{
                  product_id: product_id,
                  vcode: vcode,
                  _token: $("#token").val()
                },
            success:function(data) {                
                if (data) {
                    $("#sell_price").html('৳'+data.sale_price); 
                    if (data.old_price) {
                        $("#old_price").html('৳'+data.old_price);
                    } else {
                        $("#old_price").html(null);
                    } 
                    $('#input-quantity').removeAttr('disabled');
                    $('.submit-btn').removeAttr('disabled');
                    $('.submit-btn').css('opacity', '1');
                    $("#message").html(null)
                }else {
                    $("#sell_price").html(null);  
                    $("#old_price").html(null);
                    $('#input-quantity').attr('disabled', 'true');
                    $('.submit-btn').attr('disabled', 'true');
                    $('.submit-btn').css('opacity', '.5');
                    $("#message").html('<p class="" style="margin: 15px 0 0;color: red;font-weight: 550;">এই ভেরিয়েন্ট টি বর্তমানে স্টকে নেই অন্য ভেরিয়েন্ট পছন্দ করুন।</p>')
                }
                //   console.log(data);
            }
    
    
        });
    });
});