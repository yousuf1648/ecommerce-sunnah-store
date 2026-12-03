//add row
$('body').on('click','.UnitAddBtn' ,function() {
    var unit_vals = [];
    $('.unit').each(function(i, item) {
        var uid = $(item).val();
        var uvalue = $('#pricing_row:last-child').find('.unit_'+uid).val();
        unit_vals.push(uvalue);
    });
    var sale_price = $('#pricing_row:last-child').find('#sale_price').val();
    var old_price = $('#pricing_row:last-child').find('#old_price').val();
    var feature = $('#pricing_row:last-child').find('#feature').prop('selectedIndex');
    var itemData = $(this).parent().parent().parent(); 
    $('#pricing').append('<div class="clearfix d-block" id="pricing_row">'+itemData.html()+'</div>'); 
    $('#pricing_row:last-child').find(':input').val('');

    $('.unit').each(function(i, item) {
        var uid = $(item).val();
        $('#pricing_row:last-child').find('.unit_'+uid).val(unit_vals[i]);
    });
    
    $('#pricing_row:last-child').find('#sale_price').val(sale_price);
    $('#pricing_row:last-child').find('#old_price').val(old_price);
    $('#pricing_row:last-child').find('#feature').prop('selectedIndex',feature);
});
//remove row
$('body').on('click','.UnitRemoveBtn' ,function() {
    $(this).parent().parent().parent().remove();
});