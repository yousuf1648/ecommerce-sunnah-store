@extends('layouts.backend.app')

@section('title','Coupon create')

@push('css')
  <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
@endpush

@section('content')
<div class="col-xs-12">
  <div class="card mb-4 mt-4">
      <div class="card-header">
        {{$title}}
      </div>
      <div class="card-body p-5">
        <form action="{{ route('admin.coupon.update',$coupon->id) }}" method="POST" >
            @csrf
            @method('PUT')

          <div class="form-group">
              <div>
                <label for="name">Product <i class="text-danger">*</i></label>
              </div>
              <div>
                  <select name="product_id" class="form-control select2" required id="">
                    <option value="">Select Product</option>
                    <option @if($coupon->product_id == "all") selected @endif value="all">All Product</option>
                    @foreach ($products as $product)
                      <option @if ($coupon->product_id == $product->id)
                        selected 
                      @endif value="{{$product->id}}">{{$product->title}}  / @if ($product->merchant_id)
                                    {{ $product->Merchant->name }}
                                @else
                                    {{ config('app.name') }}
                                @endif</option>
                    @endforeach
                    
                  </select>
              </div>
          </div>

         <div class="form-group">
             <label for="name">Coupon Code <i class="text-danger">*</i></label>
             <input type="text" required class="form-control" name="coupon_code" value="{{ $coupon->coupon_code }}"  placeholder="Coupon">
         </div>

         <div class="form-group">
             <label for="name">Discount <i class="text-danger">*</i></label>
             <input type="number" required class="form-control" name="discount" value="{{ $coupon->discount }}"  placeholder="Discount">
         </div>

         <div class="form-group">
             <label for="name">Discount Type <i class="text-danger">*</i></label>
             <select required name="type" class="form-control">
               <option @if($coupon->type == "tk") selected @endif value="tk">Tk</option>
               <option @if($coupon->type == "percent") selected @endif value="percent">% Percent</option>
             </select>
         </div>

        {{-- <div class="form-group">
          <div>
            <label for="name">Affiliate Member (Optional)</label>
          </div>
          <div>
              <select name="user_id" class="form-control select2" id="">
                <option value="">-- Select Member --</option>
                @foreach ($users as $user)
                  <option @if ($coupon->user_id == $user->id)
                    selected 
                  @endif value="{{$user->id}}">{{$user->name}} / {{$user->phone}}</option>
                @endforeach
              </select>
          </div>
        </div>

         <div class="form-group">
             <label for="name">Affiliate Discount (Optional)</label>
             <input type="number" class="form-control" name="affiliate_discount" value="{{ $coupon->affiliate_discount }}"  placeholder="Discount">
         </div>

         <div class="form-group">
             <label for="name">Discount Type (Optional)</label>
             <select name="aff_dis_type" class="form-control">
              <option value="">-- Select One --</option>
              <option @if($coupon->aff_dis_type == "tk") selected @endif value="tk">Tk</option>
              <option @if($coupon->aff_dis_type == "percent") selected @endif value="percent">% Percent</option>
             </select>
         </div> --}}

         <div class="form-group">
           <label>Status <i class="text-danger">*</i></label>
           <div class="form-check">
               <label class="radio-inline">
               <input @if($coupon->status == "Active") checked @endif type="radio" name="status" value="Active"  checked="checked" >Active</label>
               <label class="radio-inline">
               <input @if($coupon->status == "Inactive") checked @endif type="radio" name="status" value="Inactive"  >Inactive</label>
           </div>
         </div>

          <div class="form-group">
              <div>
                  <div class="ui buttons">
                      <button type="submit" class="btn btn-success btn-sm">Submit</button>
                      <button type="button" onclick="window.open('', '_self', ''); window.close();" class="btn btn-dark btn-sm">Back</button>

                  </div>
              </div>
          </div>
        </form>
      </div>
  </div>
</div>
    
@endsection

@push('js')
<script src="{{asset('js/select2.full.min.js')}} "></script>
<script>
  jQuery(document).ready(function($) {
    $('.select2').select2();
  });
</script>
@endpush