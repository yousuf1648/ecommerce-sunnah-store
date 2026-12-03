<div class="product-details-summary">
    <div class="container">
        <div class="basic row">
            <div class="col-md-5 left">
                <div class="images product-images">
                    <div class="marks">
                        @if ($product->availability=="Out of stock")
                          <span class="mark bg-dark">Stock Out</span>
                        @else
                          @if ($product->discount>0)
                            <span class="mark ">{{ number_format($product->discount) }}% OFF</span>
                          @endif
                        @endif

                        {{-- <span class="mark new">New</span> --}}
                        @if ($product->condition=="used")
                            <span class="mark">Used</span>
                        @endif
                    </div>
                    <div class="product-img-holder">
                        <div id="main_image_0" class="product-img--main active" data-scale="2.2" data-image="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}">
                          <img
                              class="main-img"
                              src="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}"
                              title='{{$product->title}}'
                              alt='{{$product->title}}'
                              width="500"
                              height="500"
                          />
                        </div>

                        @if ($product->others_photo)
                            @php
                              $post_image = explode("|",$product->others_photo);
                            @endphp

                            @foreach($post_image as $key=>$s_image)
                            <div id="main_image_{{$key+1}}" class="product-img--main" data-scale="2.2" data-image="{{ Storage::disk('public')->url('product/'.$s_image) }}">
                                <img
                                    class="main-img"
                                    src="{{ Storage::disk('public')->url('product/'.$s_image) }}"
                                    title='{{$product->title}}'
                                    alt='{{$product->title}}'
                                    width="500"
                                    height="500"
                                />
                            </div>
                            @endforeach

                        @endif
                    </div>
                    <ul class="thumbnails">
                        <li>
                            <a class="thumbnail" onclick="product_image(0)" href="javascript:void()" title='{{$product->title}}'>
                                <img
                                    src="{{ Storage::disk('public')->url('product/cropped-'.$product->cover_photo) }}"
                                    title='{{$product->title}}'
                                    alt='{{$product->title}}'
                                    width="74"
                                    height="74"
                                />
                            </a>
                        </li>
                        @if ($product->others_photo)
                            @php
                              $post_image = explode("|",$product->others_photo);
                            @endphp
                            @foreach($post_image as $key=>$s_image)
                                <li>
                                    <a class="thumbnail" onclick="product_image({{$key+1}})" href="javascript:void()" title='{{$product->title}}'>
                                        <img
                                            src="{{ Storage::disk('public')->url('product/cropped-'.$s_image) }}"
                                            title='{{$product->title}}'
                                            alt='{{$product->title}}'
                                            width="74"
                                            height="74"
                                        />
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

            </div>
            <div class="col-md-7 right" id="product">
                <div class="pd-summary">
                    <div class="product-short-info">
                        <h1 itemprop="name" class="product-name">{{$product->title}}</h1>
                        <table class="product-info-table">
                            <tbody>
                                <tr class="product-info-group">
                                    <td class="product-info-label">Status</td>
                                    <td class="product-info-data product-status">
                                        @if ($product->availability=="Out of stock")
                                          <span class="bg-dark" style="color: white; padding: 2px 5px;border-radius: 5px;">Stock Out</span>
                                        @else
                                          <span class="new" style="color: white; padding: 2px 5px;border-radius: 5px;">In Stock</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="product-info-group">
                                    <td class="product-info-label">Condition</td>
                                    <td class="product-info-data product-code">
                                        <span style="text-transform: capitalize;">{{$product->condition}}</span>
                                    </td>
                                </tr>

                                <tr class="product-info-group">
                                    <td class="product-info-label">Category</td>
                                    <td class="product-info-data product-code">
                                        <a href="{{ route('category',$product->Category->slug) }}" class="product-category">{{$product->Category->name}}</a>
                                    </td>
                                </tr>
                                @if ($product->brand_id)
                                    <tr class="product-info-group" itemprop="brand" itemtype="http://schema.org/Thing" itemscope="">
                                        <td class="product-info-label">Brand</td>
                                        <td class="product-info-data product-brand" itemprop="name">
                                            <a href="{{ route('brand',$product->Brand->slug) }}" class="product-category">{{$product->Brand->name}}</a>
                                        </td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                        <div class="p-item-price details" style="margin-bottom: 10px;text-align: left;">
                            @if (price($product->id)[1])
                            <span class="price-old" id="old_price">৳{{ number_format(price($product->id)[1]) }}</span>
                            @endif
                            <span class="price-new" id="sell_price">৳{{ number_format(price($product->id)[0]) }}</span>
                        </div>
                    </div>
                    @if ($product->short_description)
                        <div class="short-description" itemprop="offers" itemscope="" itemtype="http://schema.org/Offer" style="margin-top: 5px;">
                            {!! $product->short_description !!}
                            <ul>
                                <li class="view-more" data-area="description">Read More</li>
                            </ul>
                        </div>
                    @endif

                    @if ($product->availability != "Out of stock")
                        <form class="mb-0" action="{{ route('add_to_cart_with_quentity') }}" method="POST">
                            @csrf
                            <input type="hidden" name="pid" id="pid" value="{{$product->id}}">

                            <div class="product-details-size">
                                <table>
                                    @foreach ($punits as $i => $punit)
                                    @php
                                        $unit_values = explode(",",$punit->value);
                                    @endphp
                                        <tr>
                                            <td width="80px" style="padding-bottom: 10px;">{{$punit->Unit->name}}: </td>
                                            <td width="200px" style="padding-bottom: 10px;">
                                                <select onchange="varient_change()" class="ml-2 p-2 varient" required name="varient[]" >
                                                    @foreach ($unit_values as $value)
                                                        <option @if (price($product->id)[3])
                                                            @foreach (price($product->id)[3] as $item)
                                                                @if ($item == $value) selected @endif
                                                            @endforeach
                                                        @endif value="{{$value}}">{{pu_val($value)->name}}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>

                            </div>

                            <div class="cart-option">
                                <label class="quantity">
                                    <span class="ctl decrement"><i class="material-icons">remove</i></span>
                                    <span class="qty"><input type="text" name="quantity" id="input-quantity" value="1" size="2" /></span>
                                    <span class="ctl increment"><i class="material-icons">add</i></span>
                                </label>

                                @if (price($product->id)[0])
                                    <div id="pactbtn">
                                        <button type="submit" name="submit" value="add_to_cart" class="btn submit-btn dtails_cart" data-loading-text="Loading..." style="margin-right: 5px;">Add to Cart</button>

                                        <button type="submit" name="submit" value="buy_now" class="btn submit-btn" data-loading-text="Loading...">Buy Now</button>
                                    </div>
                                @endif

                            </div>

                        </form>

                    @endif

                    <div id="message"></div>
                    <p class="m-tb-15" style="margin-bottom: 0px;"><strong>যে কোন ধরনের তথ্যের জন্য যোগাযোগ করুন।</strong></p>
                    <p><strong>Call: 01957995131</strong></p>
                    <div class="m-t-15">
                        <label for="" class="text-uppercase">Share on:</label>
                        <div class="d-flex">
                            <div class="sharethis-inline-share-buttons" style="margin-top: 8px;z-index: 1;"></div>
                            <div class="separator">|</div>
                            <div class="copy_link">
                                <a id="affiliate_link_{{$product->id}}" href="javascript:void()" onclick="affiliate_link_copy({{$product->id}})" class="tooltip" rel="{{ route('product_details',$product->slug) }}"><i class="material-icons">link</i></a> <span class="tooltip_content">Copy link</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
