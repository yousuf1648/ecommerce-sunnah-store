<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('sitemap.xml','SitemapController@index');
Route::get('/','HomeController@welcome')->name('home');
Route::get('/policy/{slug}','HomeController@policy')->name('policy');
Route::get('/contact','HomeController@contact')->name('contact');
Route::post('/contuct-form','HomeController@contuct_form')->name('contuct_form');
Route::get('/type/{slug}','HomeController@product_type')->name('product_type');
Route::get('/video-gallery','HomeController@video_gallery')->name('video_gallery');

Route::get('/category/{slug}','PageController@category')->name('category');
Route::get('/product/{slug}','PageController@product_details')->name('product_details');

// product landing pages
Route::get('/lp/{slug}','LandingController@show')->name('landing.show');
Route::post('/lp/{slug}/order','LandingController@order')->name('landing.order');

Route::get('/filter','FilterController@filter')->name('filter');
Route::get('/brands','FilterController@all_brand')->name('all_brand');
Route::get('/brand/{slug}','FilterController@brand')->name('brand');
Route::get('/search','FilterController@search')->name('search');
Route::post('/ajax-search','FilterController@ajax_search')->name('ajax_search');
Route::post('/coupon-ajax-price','FilterController@coupon_ajax_price')->name('coupon_ajax_price');
Route::post('/coupon-ajax-buy-now-price','FilterController@coupon_ajax_buy_now_price')->name('coupon_ajax_buy_now_price');
Route::post('/vcode-to-ajax-price','FilterController@vcode_to_ajax_price')->name('vcode_to_ajax_price');

// for cart
Route::get('/cart','CartController@cart')->name('cart');
Route::get('/add-to-cart/{product_id}','CartController@add_to_cart')->name('add_to_cart');
Route::post('/add_to_cart_with_size_color','CartController@add_to_cart_with_size_color')->name('add_to_cart_with_size_color');
Route::post('/add_to_cart_with_quentity','CartController@add_to_cart_with_quentity')->name('add_to_cart_with_quentity');

Route::get('/remove-cart/{id}','CartController@cart_remove')->name('cart_remove');
Route::post('/cart-update','CartController@cart_update')->name('cart_update');

Route::get('/buy-now','CheckoutURLController@buy_now')->name('buy_now');
Route::post('/buy-now-post-5sd4f8e5sd4f8e','CheckoutURLController@buy_now_post')->name('buy_now_post');

Route::get('/checkout','CheckoutURLController@checkout')->name('checkout');
Route::post('/checkout-post-sdklfjei6sd5f9e','CheckoutURLController@checkout_sdifei56')->name('checkout_sdifei56');
Route::get('/success','CheckoutURLController@success')->name('success');


Route::get('/bkash/checkout-url/callback', 'CheckoutURLController@callback')->name('url-callback');

// bkash refand
Route::get('/bkash/checkout-url/refund', 'CheckoutURLController@getRefund')->name('url-get-refund');
Route::post('/bkash/checkout-url/refund', 'CheckoutURLController@refund')->name('url-refund');

Route::get('/bkash/checkout-url/refund-status', 'CheckoutURLController@getRefundStatus')->name('url-get-refund-status');
Route::post('/bkash/checkout-url/refund-status', 'CheckoutURLController@refundStatus')->name('url-refund-status');

// ----------registration-----------
Route::get('/verify','RegistrationController@verify')->name('verify');
Route::get('/confirm','RegistrationController@confirm')->name('confirm');
Route::get('/resend-code-56sd4fe8961bba75','RegistrationController@resend')->name('resend');
Route::post('/confirm-post','RegistrationController@confirm_post')->name('confirm_post');
Route::get('/forgot-password-6425s6df4c61bba75','RegistrationController@forgot_password')->name('forgot_password');
Route::post('/forgot-password-post','RegistrationController@forgot_password_post')->name('forgot_password_post');

// ----------affiliate------------
Route::get('/affiliate','RegistrationController@affiliate')->name('affiliate');

Auth::routes();

Route::group(['as'=>'admin.','prefix'=>'admin','namespace'=>'Admin','middleware'=>['auth','admin']], function (){
    Route::get('/dashboard','DashboardController@dashboard')->name('dashboard');
    Route::get('/members','DashboardController@member')->name('member');
    Route::get('/member-search','DashboardController@member_search')->name('member_search');
    Route::resource('category','CategoryController');

    // for unit
    Route::resource('unit','UnitController');
    Route::get('/unit-value/{id}','UnitController@unit_value')->name('unit_value');
    Route::post('/unit-value-post','UnitController@value_post')->name('value_post');
    Route::post('/unit-value-update','UnitController@value_update')->name('value_update');

    Route::resource('brand','BrandController');
    Route::resource('besidecity','BesidecityController');
    Route::resource('coupon','CouponController');

    // for product
    Route::resource('product','ProductController');
    Route::get('/product-pricing/{id}','ProductController@product_pricing')->name('product_pricing');
    Route::post('/product-pricing-post','ProductController@product_pricing_post')->name('product_pricing_post');
    Route::get('/product-search','ProductController@product_search')->name('product_search');
    // product landing pages
    Route::get('/landing-pages','LandingPageController@index')->name('landing.index');
    Route::get('/product/{product}/landing','LandingPageController@edit')->name('landing.edit');
    Route::post('/product/{product}/landing','LandingPageController@save')->name('landing.save');
    Route::delete('/landing-image/{id}','LandingPageController@destroyImage')->name('landing.image_destroy');
    Route::delete('/landing-pages/{id}','LandingPageController@destroy')->name('landing.destroy');

    Route::post('editor-image-upload', 'ProductController@uploadImage')->name('editor_image_upload');
    Route::post('editor-image-delete', 'ProductController@deleteImage')->name('editor_delete_image');

    Route::resource('review','ReviewController');
    Route::get('/review-search','ReviewController@review_search')->name('review_search');

    // for order management
    Route::get('/all-orders','OrderController@all_order')->name('all_order');
    Route::get('/pending-orders','OrderController@pending_order')->name('pending_order');
    Route::get('/confirmed-orders','OrderController@confirmed_order')->name('confirmed_order');
    Route::get('/processing-orders','OrderController@processing_order')->name('processing_order');
    Route::get('/delivered-orders','OrderController@delivered_order')->name('delivered_order');
    Route::get('/successed-orders','OrderController@successed_order')->name('successed_order');
    Route::get('/refund-orders','OrderController@refund_order')->name('refund_order');
    Route::get('/canceled-orders','OrderController@canceled_order')->name('canceled_order');

    Route::get('/order-details/{order_id}','OrderController@order_view')->name('order_view');
    Route::post('/order_status_change','OrderController@order_status_change')->name('order_status_change');
    Route::get('/invoice/{order_id}','OrderController@cash_memo')->name('cash_memo');
    Route::post('/order_update','OrderController@order_update')->name('order_update');
    Route::get('/order-search','OrderController@order_search')->name('order_search');

    // --------purchase report--------
    Route::get('/purchase','PurchaseController@purchase')->name('purchase');
    Route::get('/purchase-search','PurchaseController@purchase_search')->name('purchase_search');

    // --------affiliate start--------
    Route::get('/affiliate-member','AffiliateController@affiliate_member')->name('affiliate_member');
    Route::get('/affiliate-member-details/{user_id}','AffiliateController@affiliate_member_details')->name('affiliate_member_details');
    Route::get('/affiliate-member-search','AffiliateController@affiliate_member_search')->name('affiliate_member_search');
    Route::get('/affiliate-order','AffiliateController@affiliate_order')->name('affiliate_order');
    Route::get('/affiliate-order-search','AffiliateController@affiliate_order_search')->name('affiliate_order_search');
    Route::resource('payment','PaymentController');
    Route::get('/payment-search','PaymentController@payment_search')->name('payment_search');


    // --------affiliate end--------

    // for slider/banner
    Route::resource('slider','SliderController');
    Route::resource('policy','PolicyController');
    Route::resource('banner','BannerController');
    Route::resource('video','VideoController');
    // for contact message
    Route::resource('message','MessageController');

    // for website setting
    Route::resource('website','WebsiteController');

    // for settings
    Route::get('settings','DashboardController@settings')->name('settings');
    Route::put('password-update','DashboardController@updatePassword')->name('password.update');

});

Route::group(['as'=>'user.','prefix'=>'user','namespace'=>'User','middleware'=>['auth','user']], function (){
    Route::get('/information','InformationController@information')->name('dashboard');
    Route::put('profile-update','InformationController@updateProfile')->name('profile.update');
    Route::put('password-update','InformationController@updatePassword')->name('password.update');

    // for checkout
    Route::resource('checkout','CheckoutController');
    Route::resource('wishlist','WishlistController');
    Route::get('/review-form/{pid}','WishlistController@review_form')->name('review_form');
    Route::post('/review','WishlistController@review')->name('review');
    Route::get('/my-order','CheckoutController@my_order')->name('my_order');
    Route::get('/order-cancel/{order_id}','CheckoutController@order_cancel')->name('order_cancel');
    Route::get('/order-success/{order_id}','CheckoutController@order_success')->name('order_success');
    Route::get('/order-details/{order_id}','CheckoutController@order_view')->name('order_view');

});

Route::group(['as'=>'editor.','prefix'=>'editor','namespace'=>'Editor','middleware'=>['auth','editor']], function (){
    Route::get('/dashboard','DashboardController@dashboard')->name('dashboard');

});

Route::group(['as'=>'affiliate.','prefix'=>'affiliate','namespace'=>'Affiliate','middleware'=>['auth','affiliate']], function (){
    Route::get('/dashboard','DashboardController@dashboard')->name('dashboard');

    Route::get('/affiliate-order','AffiliateController@affiliate_order')->name('affiliate_order');
    Route::get('/affiliate-order-search','AffiliateController@affiliate_order_search')->name('affiliate_order_search');
    Route::resource('payment','PaymentController');

    // for settings
    Route::get('settings','DashboardController@settings')->name('settings');
    Route::put('password-update','DashboardController@updatePassword')->name('password.update');
});
