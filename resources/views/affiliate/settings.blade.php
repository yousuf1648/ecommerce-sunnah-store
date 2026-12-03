@extends('layouts.backend.app')

@section('title','Password change')

@push('css')

@endpush

@section('content')
<div class="col-lg-10 col-md-12 col-lg-offset-1">
  <div class="card mb-4 mt-4">
      <div class="card-header">
        <i class="fas fa-chart-area mr-1"></i>Change Password
      </div>
      <div class="card-body">
        <form action="{{ route('affiliate.password.update') }}" method="POST" >
          @csrf
          @method('PUT')

          <div class="form-group row">
              <label for="Company Name" class="col-md-3 col-form-label">Old Password :  <i class="text-danger">*</i></label>
              <div class="col-md-9">
                  <input type="password" id="old_password" class="form-control" placeholder="Enter your old password" name="old_password">
              </div>
          </div>

          <div class="form-group row">
              <label for="Provider Name" class="col-md-3 col-form-label">New Password :  <i class="text-danger">*</i></label>
              <div class="col-md-9">
                  <input type="password" id="password" class="form-control" placeholder="Enter your new password" name="password">
              </div>
          </div>

          <div class="form-group row">
              <label for="Provider Phone" class="col-md-3 col-form-label">Confirm Password :  <i class="text-danger">*</i></label>
              <div class="col-md-9">
                  <input type="password" id="confirm_password" class="form-control" placeholder="Enter your new password again" name="password_confirmation">
              </div>
          </div>


          <div class="form-group row">
              <div class="col-sm-offset-3 col-sm-6">
                  <div class="ui buttons">
                      <button type="submit" class="btn btn-primary m-t-15 waves-effect">Change Password</button>

                  </div>
              </div>
          </div>
        </form>
      </div>
  </div>
</div>
    
@endsection

@push('js')

@endpush