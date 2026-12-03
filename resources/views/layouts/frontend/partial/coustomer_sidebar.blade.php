<ul class="list-group list-group-flush custom_sidebar mb-50">
  <li class="list-group-item"><a href="{{ route('user.dashboard') }}" class="{{ Request::is('user/information') ? 'current' : '' }}"> Account Information</a></li>
  <li class="list-group-item"><a href="{{ route('user.my_order') }}" class="{{ Request::is('user/my-order') || Request::is('user/order*') ? 'current' : '' }}"> My Orders</a></li>
  <li class="list-group-item"><a href="{{ route('user.wishlist.index') }}" class="{{ Request::is('user/wishlist') ? 'current' : '' }}">Wishlist</a></li>
  <li class="list-group-item"><a class="" href="{{ route('logout') }}" onclick="event.preventDefault();
      document.getElementById('logout-form').submit();" > Logout</a></li>
</ul>



