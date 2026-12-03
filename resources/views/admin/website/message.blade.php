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
                    <th width="5%">SL</th>
                    <th width="15%">Name</th>
                    <th width="10%">Phone</th>
                    <th width="15%">Email</th>
                    <th width="35%">Message</th>
                    <th  width="10%" class="text-center">Date</th>
                    <th  width="10%" class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($messeges as $key=>$messege)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{ $messege->name }}</td>
                            <td>{{ $messege->phone }}</td>
                            <td>{{ $messege->email }}</td>
                            <td>{{ $messege->message }}</td>
                            <td>{{ $messege->created_at->format('d-m-Y') }}</td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-xs" type="button" onclick="deleteData({{ $messege->id }})">
                                    <i class="fa fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $messege->id }}" action="{{ route('admin.message.destroy',$messege->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$messeges->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')
<script src="{{ asset('js/sweetalert2.all.js') }}"></script>

<script>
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