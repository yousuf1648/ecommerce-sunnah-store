// product details image slider
function product_image(data) {
  $('.product-img--main').removeClass('active');
  $('#main_image_'+data).addClass('active');
}

jQuery(document).ready(function($) {
  $('.product-img--main')
    // tile mouse actions
    .on('mouseover', function(){
      $(this).children('.product-img--main__image').css({'transform': 'scale('+ $(this).attr('data-scale') +')'});
    })
    .on('mouseout', function(){
      $(this).children('.product-img--main__image').css({'transform': 'scale(1)'});
    })
    .on('mousemove', function(e){
      $(this).children('.product-img--main__image').css({'transform-origin': ((e.pageX - $(this).offset().left) / $(this).width()) * 100 + '% ' + ((e.pageY - $(this).offset().top) / $(this).height()) * 100 +'%'});
    })
    // tiles set up
    .each(function(){
      $(this)
        // add a image container
        .append('<div class="product-img--main__image"></div>')
        // set up a background image for each tile based on data-image attribute
        .children('.product-img--main__image').css({'background-image': 'url('+ $(this).attr('data-image') +')'});
    });
});