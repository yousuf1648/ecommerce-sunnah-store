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
    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="text-right">
            <form action="{{ route('admin.review_search') }}" method="get">
              <input name="search" type="text" id="search" placeholder="Product code / Title" title="Product code." value="{{$search}}">
              <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><br>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th width="5%">SL</th>
                    <th width="15%">Date</th>
                    <th width="7%">P.Code</th>
                    <th width="20%">Title</th>
                    <th width="30%">Review</th>
                    <th width="7%">Rating</th>
                    <th width="12%">By</th>
                    <th class="text-center" width="6%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @php
                        $sl = ($reviews->currentPage()-1) * $reviews->perPage();
                        $sl++;
                    @endphp
                    @foreach($reviews as $key=>$review)
                        <tr>
                            <td>{{$sl++}}</td>
                            <td>{{ $review->created_at->format('d-m-Y h:i a') }}</td>
                            <td>{{ $review->Product->product_code }}</td>
                            <td title="{{$review->Product->title}}">{{ str_limit($review->Product->title,40) }}</td>

                            <td>{{ $review->opinion }}</td>
                            <td>{{ $review->rating }}</td>
                            <td>{{ $review->User->name }}</td>
                            <td class="text-center">
                                {{-- <a href="{{ route('admin.review.edit',$review->id) }}" class=" waves-effect btn btn-warning btn-xs">
                                    <i class="fa fa-pencil"></i>
                                </a> --}}
                                <button class="btn btn-danger btn-xs" type="button" onclick="deleteData({{ $review->id }})">
                                      <i class="fa fa-trash"></i>
                                  </button>
                                  <form id="delete-form-{{ $review->id }}" action="{{ route('admin.review.destroy',$review->id) }}" method="POST" style="display: none;">
                                      @csrf
                                      @method('DELETE')
                                  </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                
            </table>
            {{$reviews->onEachSide(2)->links()}}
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