 @extends('layouts.frontend.app')

@section('title')
    {{$title}}
@endsection


@section('meta')
   
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/user-panel.css') }}?v={{ filemtime(public_path('assets/css/user-panel.css')) }}">
    <style>
        #info {
            cursor: pointer;
            color: #159758;
        }
        #info:hover {
            color: #107340;
        }
    </style>
@endpush

@section('content')
<section class="after-header p-tb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="{{ route('home') }}"><i class="material-icons" title="Home">home</i></a>
            </li>
            <li><a href="">{{$title}}</a></li>
        </ul>
    </div>
</section>


<main class="p-tb-15">

  <div class="container account-container custom-account-container">
    <div class="row">
      <div class="sidebar widget widget-dashboard mb-lg-0 mb-3 col-md-3 order-0">
        <div class="p-15 ws-box m-b-15">
          @include('layouts.frontend.partial.coustomer_sidebar')
        </div>
      </div>
      <div class="col-md-9 order-lg-last order-1 tab-content">
        <div class="">
          <h3 class="account-sub-title">Account Information <button class="btn btn-sm m-b-15" id="myBtn" >Edit</button></h3>
          <div class="box-border">
              <div class="card">

                  <div class="card-body">
                      <h6><strong>Name</strong> : {{Auth::user()->name}}</h6>
                      <h6><strong>Phone</strong> : {{Auth::user()->phone}}</h6>
                      <h6><strong>Mail</strong> : {{Auth::user()->email}}</h6>
                      <h6><strong>Address</strong> : {{Auth::user()->address}}</h6>
                      <br>
                      <p><input type="checkbox" name="change_password">
                        <strong><label>Change Password</label></strong></p>
                  </div>
              </div>
              <br>

              <div id="account-chage-pass" class="card d-none">
                  <div class="card-header">
                    <h4 class="checkout-sep"> Change Password</h4>
                  </div>
                  <div class="card-body">
                    <div style="padding:15px;">
                      <form method="POST" action="{{ route('user.password.update') }}" class="form-horizontal">
                          @csrf
                          @method('PUT')

                          <div class="row">
                              <div class="col-md-6">
                                  <div class="form-group required-field">
                                      <label for="acc-pass2">Old Password</label>
                                      <input type="password" id="old_password" class="form-control" placeholder="Enter your old password" name="old_password">
                                  </div>

                                  <div class="form-group required-field">
                                      <label for="acc-pass2">New Password</label>
                                      <input type="password" id="password" class="form-control" placeholder="Enter your new password" name="password">
                                  </div>

                                  <div class="form-group required-field">
                                      <label for="acc-pass3">Confirm Password</label>
                                      <input type="password" id="confirm_password" class="form-control" placeholder="Enter your new password again" name="password_confirmation">
                                  </div>

                                  <div class="form-group">
                                    <button type="submit" class="btn btn-success btn-sm">UPDATE</button>
                                  </div>
                              </div><!-- End .col-md-6 -->

                          </div><!-- End .row -->

                      </form>
                    </div>
                      
                  </div>
              </div>
          </div>
        </div>

      </div><!-- End .tab-content -->
    </div><!-- End .row -->
  </div><!-- End .container -->

  <!-- The Modal -->
  <div id="myModal" class="modal">

    <!-- Modal content -->
    <div class="modal-content">
      <span class="close">&times;</span>

      <h2 class="modal-title">Edit account information</h2>

      <form action="{{ route('user.profile.update') }}" method="POST"  >
         @csrf
         @method('PUT')
          <div class="">

            <div class="">
                <div class="form-group required-field">
                    <label for="acc-pass2">Name</label>
                    <input type="text" id="name" class="form-control" required placeholder="Full Name" name="name" value="{{Auth::user()->name}}">
                </div><!-- End .form-group -->
            </div><!-- End .col-md-6 -->

            <div class="">
                <div class="form-group required-field">
                    <label for="acc-pass2">Phone </label>
                    <input required type="text" id="phone" class="form-control" placeholder="Phone Number" name="phone" value="{{Auth::user()->phone}}">
                </div><!-- End .form-group -->
            </div><!-- End . -->

            <div class="">
                <div class="form-group required-field">
                    <label for="acc-pass2">Email</label>
                    <input required type="text" id="email" class="form-control" placeholder="Email" name="email" value="{{Auth::user()->email}}">
                </div><!-- End .form-group -->
            </div><!-- End . -->

            <div class="">
                <div class="form-group required-field">
                    <label for="acc-pass2">Address</label>
                    <textarea required id="address" class="form-control" placeholder="Address" name="address" rows="4">{{Auth::user()->address}}</textarea>
                </div><!-- End .form-group -->
            </div><!-- End . -->

          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success m-t-15 waves-effect">Update</button>
                                                                          
          </div>
      </form>
    </div>

  </div>

</main><!-- End .main -->
  
@endsection

@push('js')
<script>
  jQuery(document).ready(function($) {
    $('input[type=checkbox][name=change_password]').on('click', function(event) {
      if(this.checked)
      {
          $('#account-chage-pass').addClass('d-block');
          $('#account-chage-pass').removeClass('d-none');
      }
      else
      {
          $('#account-chage-pass').addClass('d-none');
          $('#account-chage-pass').removeClass('d-block');
      }
    });
  });
</script>

@endpush
