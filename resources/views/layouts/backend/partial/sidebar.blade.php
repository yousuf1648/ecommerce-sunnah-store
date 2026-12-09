<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                @if(Request::is('admin*')) 
                    <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-tachometer"></i>
                        </div>
                        Dashboard
                    </a>

                    <a class="nav-link {{ Request::is('admin/category') ? 'active' : '' }}" href="{{ route('admin.category.index') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-list"></i>
                        </div>
                        Category
                    </a>

                    <a class="nav-link {{ Request::is('admin/besidecity') ? 'active' : '' }}" href="{{ route('admin.besidecity.index') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-road"></i>
                        </div>
                        Sub Dhaka City
                    </a>

                    <a class="nav-link {{ Request::is('admin/coupon*') ? 'active' : '' }}" href="{{ route('admin.coupon.index') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-tags"></i>
                        </div>
                        Coupon
                    </a>

                    <a class="nav-link collapsed" href="javascript:void()" data-toggle="collapse" data-target="#units" aria-expanded="false" aria-controls="units">
                        <div class="sb-nav-link-icon"><i class="fa fa-anchor"></i></div>
                        Additional Units
                        <div class="sb-sidenav-collapse-arrow"><i class="fa fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('admin/unit*')||Request::is('admin/brand') ? 'in' : '' }}" id="units" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{ Request::is('admin/unit') ? 'active' : '' }}" href="{{ route('admin.unit.index') }}">
                                <span>Create new unit</span>
                            </a>

                            @foreach (units() as $unit)
                            <a class="nav-link {{ Request::is('admin/unit/".$unit->id."') ? 'active' : '' }}" href="{{ route('admin.unit_value',$unit->id) }}">
                                <span>{{$unit->name}}</span>
                            </a>
                            @endforeach
                            
                            <a class="nav-link {{ Request::is('admin/brand') ? 'active' : '' }}" href="{{ route('admin.brand.index') }}">
                                <span>Brands</span>
                            </a>
                        </nav>
                    </div>

                    <a class="nav-link collapsed" href="javascript:void()" data-toggle="collapse" data-target="#product" aria-expanded="false" aria-controls="product">
                        <div class="sb-nav-link-icon"><i class="fa fa-cubes"></i></div>
                        Products
                        <div class="sb-sidenav-collapse-arrow"><i class="fa fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('admin/product*')||Request::is('admin/landing*') ? 'in' : '' }}" id="product" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{ Request::is('admin/product/create') ? 'active' : '' }}" href="{{ route('admin.product.create') }}">
                                <span>Product Posting</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/product')||Request::is('admin/product-search*')||Request::is('admin/product-pricing*') ? 'active' : '' }}" href="{{ route('admin.product.index') }}">
                                <span>Product List</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/landing*') ? 'active' : '' }}" href="{{ route('admin.landing.index') }}">
                                <span>Landing Pages</span>
                            </a>
                        </nav>
                    </div>

                    <a class="nav-link {{ Request::is('admin/review*') ? 'active' : '' }}" href="{{ route('admin.review.index') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-tags"></i>
                        </div>
                        Customer Reviews
                    </a>

                    @php
                      $order_pending = App\Order::where('order_status','Pending')->count();
                      $order_Confirmed = App\Order::where('order_status','Confirmed')->count();
                      $order_Delivered = App\Order::where('order_status','Delivered')->count();
                      $order_Successed = App\Order::where('order_status','Successed')->count();
                      $order_Processing = App\Order::where('order_status','Return')->count();
                      $order_Refund = App\Order::where('order_status','Refund')->count();
                      $order_Canceled = App\Order::where('order_status','Canceled')->count();
                    @endphp

                    <a class="nav-link collapsed" href="javascript:void()" data-toggle="collapse" data-target="#order" aria-expanded="false" aria-controls="order">
                        <div class="sb-nav-link-icon"><i class="fa fa-pencil-square-o"></i></div>
                        Order Management
                        <div class="sb-sidenav-collapse-arrow"><i class="fa fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('admin/all-orders') ||Request::is('admin/order-details*') || Request::is('admin/pending-orders') || Request::is('admin/refund-orders') || Request::is('admin/confirmed-orders') || Request::is('admin/processing-orders') || Request::is('admin/delivered-orders') || Request::is('admin/successed-orders') || Request::is('admin/canceled-orders')|| Request::is('admin/order-search*') ? 'in' : '' }}" id="order" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{ Request::is('admin/pending-orders') ? 'active' : '' }}" href="{{ route('admin.pending_order') }}">
                                <span>Pending Orders @if ($order_pending > 0) ( {{$order_pending}} ) @endif</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/confirmed-orders') ? 'active' : '' }}" href="{{ route('admin.confirmed_order') }}">
                                <span>Confirmed Orders @if ($order_Confirmed > 0) ( {{$order_Confirmed}} ) @endif</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/delivered-orders') ? 'active' : '' }}" href="{{ route('admin.delivered_order') }}">
                                <span>Delivered Orders @if ($order_Delivered > 0) ( {{$order_Delivered}} ) @endif</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/successed-orders') ? 'active' : '' }}" href="{{ route('admin.successed_order') }}">
                                <span>Successed Orders @if ($order_Successed > 0) ( {{$order_Successed}} ) @endif</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/processing-orders') ? 'active' : '' }}" href="{{ route('admin.processing_order') }}">
                                <span>Return Orders @if ($order_Processing > 0) ( {{$order_Processing}} ) @endif</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/refund-orders') ? 'active' : '' }}" href="{{ route('admin.refund_order') }}">
                                <span>Refund Orders @if ($order_Refund > 0) ( {{$order_Refund}} ) @endif</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/canceled-orders') ? 'active' : '' }}" href="{{ route('admin.canceled_order') }}">
                                <span>Canceled Orders @if ($order_Canceled > 0) ( {{$order_Canceled}} ) @endif</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/all-orders')|| Request::is('admin/order-search*') ? 'active' : '' }}" href="{{ route('admin.all_order') }}">
                                <span>All Orders</span>
                            </a>
                        </nav>
                    </div>

                    <a class="nav-link {{ Request::is('admin/purchase*') ? 'active' : '' }}" href="{{ route('admin.purchase') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-cart-plus"></i>
                        </div>
                        Product need to purchase
                    </a>

                    {{-- <a class="nav-link collapsed" href="javascript:void()" data-toggle="collapse" data-target="#affiliate" aria-expanded="false" aria-controls="affiliate">
                        <div class="sb-nav-link-icon"><i class="fa fa-cubes"></i></div>
                        Affiliate Program @if (pending_payment()>0) ({{pending_payment()}}) @endif
                        <div class="sb-sidenav-collapse-arrow"><i class="fa fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('admin/affiliate*') || Request::is('admin/payment*') ? 'in' : '' }}" id="affiliate" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{ Request::is('admin/affiliate-order*') ? 'active' : '' }}" href="{{ route('admin.affiliate_order') }}">
                                <span>Affiliate History</span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/payment*') ? 'active' : '' }}" href="{{ route('admin.payment.index') }}">
                                <span>Payment Withdraw @if (pending_payment()>0) ({{pending_payment()}}) @endif </span>
                            </a>
                            <a class="nav-link {{ Request::is('admin/affiliate-member*') ? 'active' : '' }}" href="{{ route('admin.affiliate_member') }}">
                                <span>Affiliate Member</span>
                            </a>
                        </nav>
                    </div> --}}

                    <a class="nav-link {{ Request::is('admin/message') ? 'active' : '' }}" href="{{ route('admin.message.index') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-comments-o"></i>
                        </div>
                        Message
                    </a>

                    <a class="nav-link {{ Request::is('admin/members')||Request::is('admin/member-search') ? 'active' : '' }}" href="{{ route('admin.member') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-users"></i>
                        </div>
                        Registered Member
                    </a>
                    
                    <a class="nav-link collapsed" href="javascript:void()" data-toggle="collapse" data-target="#website" aria-expanded="false" aria-controls="website">
                        <div class="sb-nav-link-icon"><i class="fa fa-globe"></i></div>
                        Website
                        <div class="sb-sidenav-collapse-arrow"><i class="fa fa-angle-down"></i></div>
                    </a>
                    <div class="collapse {{ Request::is('admin/slider*') ||Request::is('admin/website')||Request::is('admin/policy')||Request::is('admin/banner')||Request::is('admin/video*') ? 'in' : '' }}" id="website" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link {{ Request::is('admin/slider') ? 'active' : '' }}" href="{{ route('admin.slider.index') }}">
                                <span>Slider</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/banner') ? 'active' : '' }}" href="{{ route('admin.banner.index') }}">
                                <span>Banner</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/video*') ? 'active' : '' }}" href="{{ route('admin.video.index') }}">
                                <span>Video Gallery</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/policy') ? 'active' : '' }}" href="{{ route('admin.policy.index') }}">
                                <span>Policy</span>
                            </a>

                            <a class="nav-link {{ Request::is('admin/website') ? 'active' : '' }}" href="{{ route('admin.website.index') }}">
                                <span>Setting</span>
                            </a>
                        </nav>
                    </div>

                    <a class="nav-link {{ Request::is('admin/settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-lock"></i>
                        </div>
                        Change Password
                    </a>

                    {{-- <a class="nav-link" target="_blank" href="https://accounts.rainbowgadget.com.bd" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-university"></i>
                        </div>
                        Accounting Software
                    </a> --}}
                    
                    <a class="nav-link" target="_blank" href="{{ route('home') }}" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-globe"></i>
                        </div>
                        Go to website
                    </a>

                    <a class="nav-link" style="cursor: pointer;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" >
                        <div class="sb-nav-link-icon">
                            <i class="fa fa-sign-out"></i>
                        </div>
                        Logout
                    </a>
                  
                @endif

                @if(Request::is('user*'))
                  <a class="nav-link {{ Request::is('user/dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-tachometer"></i>
                      </div>
                      Dashboard
                  </a>

                  <a class="nav-link {{ Request::is('admin/settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-lock"></i>
                      </div>
                      Change Password
                  </a>

                  <a class="nav-link" style="cursor: pointer;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-sign-out"></i>
                      </div>
                      Logout
                  </a>

                  
                @endif

                @if(Request::is('editor*'))
                  <a class="nav-link {{ Request::is('editor/dashboard') ? 'active' : '' }}" href="{{ route('editor.dashboard') }}" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-tachometer"></i>
                      </div>
                      Dashboard
                  </a>

                  <a class="nav-link {{ Request::is('admin/settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-lock"></i>
                      </div>
                      Change Password
                  </a>

                  <a class="nav-link" style="cursor: pointer;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-sign-out"></i>
                      </div>
                      Logout
                  </a>
                    
                  
                @endif
                
                @if(Request::is('affiliate*'))
                  <a class="nav-link {{ Request::is('affiliate/dashboard') ? 'active' : '' }}" href="{{ route('editor.dashboard') }}" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-tachometer"></i>
                      </div>
                      Dashboard
                  </a>
                                    
                  <a class="nav-link {{ Request::is('affiliate/affiliate-order*') ? 'active' : '' }}" href="{{ route('affiliate.affiliate_order') }}" >
                      <div class="sb-nav-link-icon">
                        <i class="fa fa-pencil-square-o"></i>
                      </div>
                        Referral History
                  </a>

                  <a class="nav-link {{ Request::is('affiliate/payment*') ? 'active' : '' }}" href="{{ route('affiliate.payment.index') }}" >
                    <div class="sb-nav-link-icon">
                      <i class="fa fa-money"></i>
                    </div>
                      Payments History
                </a>

                  <a class="nav-link {{ Request::is('affiliate/settings') ? 'active' : '' }}" href="{{ route('affiliate.settings') }}" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-lock"></i>
                      </div>
                      Change Password
                  </a>

                  <a class="nav-link" href="{{ route('home') }}" >
                    <div class="sb-nav-link-icon">
                        <i class="fa fa-globe"></i>
                    </div>
                    Go to website
                </a>

                  <a class="nav-link" style="cursor: pointer;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" >
                      <div class="sb-nav-link-icon">
                          <i class="fa fa-sign-out"></i>
                      </div>
                      Logout
                  </a>
                @endif

            </div>
        </div>
        <div class="sb-sidenav-footer py-4 mt-auto">
            <div class="small">Logged in as: {{ Auth::user()->role->name }}</div>
        </div>
    </nav>
</div>