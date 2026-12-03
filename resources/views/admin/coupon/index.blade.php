@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6"> 
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-6 col-sm-6 col-md-6 text-right">
            <a href="{{ route('admin.coupon.create') }}" target="_blank" class="btn btn-primary btn-xs">Create new coupon</a>
        </div>
    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="4%" >SL</th>
                        <th width="10%" >Coupon</th>
                        <th width="30%" >Product</th>
                        <th width="10%" >Discount</th>
                        {{-- <th width="25%" >Affiliate</th> --}}
                        <th width="8%" class="text-center">Status</th>
                        <th class="text-center" width="8%" >Action</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($coupons as $key=>$coupon)
                      <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>{{ $coupon->coupon_code }}</td>
                          <td>
                            @if ($coupon->product_id =='all')
                              ALL Product
                            @else
                              {{ $coupon->Product->title }}
                            @endif
                          </td>
                          <td>{{ $coupon->discount }} {{ $coupon->type }}</td>
                          {{-- <td>
                            @if ($coupon->user_id)
                            Mem: {{ $coupon->User->name }} - {{ $coupon->User->phone }} <br>
                            Dis: {{ $coupon->affiliate_discount }} {{ $coupon->aff_dis_type }}
                            @endif
                          </td> --}}
                          <td class="text-center">{{ $coupon->status }}</td>
                          <td class="text-center">
                              <a target="_blank" href="{{ route('admin.coupon.edit',$coupon->id) }}" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                              <button class="btn btn-danger btn-xs" type="button" onclick="deleteData({{ $coupon->id }})">
                                  <i class="fa fa-trash"></i>
                              </button>
                              <form id="delete-form-{{ $coupon->id }}" action="{{ route('admin.coupon.destroy',$coupon->id) }}" method="POST" style="display: none;">
                                  @csrf
                                  @method('DELETE')
                              </form>
                          </td>
                          
                      </tr>

                  @endforeach

                </tbody>
                
            </table>
            {{$coupons->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')
<script src="{{ asset('js/sweetalert2.all.js') }}"></script>

<script type="text/javascript">
    function deleteData(id) {
        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            confirmButtonClass: 'btn btn-success',
            cancelButtonClass: 'btn btn-danger',
            buttonsStyling: false,
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                // event.preventDefault();
                document.getElementById('delete-form-'+id).submit();
            } else if (
                // Read more about handling dismissals
                result.dismiss === swal.DismissReason.cancel
            ) {
                swal(
                    'Cancelled',
                    'Your data is safe :)',
                    'error'
                )
            }
        })
    }
</script>
@endpush