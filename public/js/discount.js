$('#regular_price').on('wheel keyup change', function(event) {
	var regular_price = $("#regular_price").val();
	var discount = $("#discount").val();

	var sell_price = regular_price - (regular_price*(discount/100));

 	$("#sell_price").val(sell_price);
});

$('#discount').on('wheel keyup change', function(event) {
	var regular_price = $("#regular_price").val();
	var discount = $("#discount").val();

	var sell_price = regular_price - (regular_price*(discount/100));

 	$("#sell_price").val(sell_price);
});

$('#sell_price').on('wheel keyup change', function(event) {
	var regular_price = $("#regular_price").val();
	var sell_price = $("#sell_price").val();

	var diff = regular_price - sell_price;
	var discount = (diff/regular_price)*100;
	if (regular_price=='') {
		discount = 0;
	}

 	$("#discount").val(discount);
});

$('#com_per').on('wheel keyup change', function(event) {
	var sell_price = $("#sell_price").val();
	var com_per = $("#com_per").val();

	var commission = sell_price*(com_per/100);

 	$("#commission").val(commission);
});

$('#commission').on('wheel keyup change', function(event) {
	var sell_price = $("#sell_price").val();
	var commission = $("#commission").val();

	var diff = commission;
	var com_per = (diff/sell_price)*100;
	if (sell_price=='') {
		com_per = 0;
	}

 	$("#com_per").val(com_per);
});
