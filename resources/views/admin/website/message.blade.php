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
            <button type="button" class="btn btn-warning btn-sm" id="delete-selected-btn" onclick="bulkDelete(false)" disabled>
                <i class="fa fa-trash"></i> সিলেক্টেড ডিলিট (<span id="selected-count">0</span>)
            </button>
            @if($messeges->total() > 0)
            <button type="button" class="btn btn-danger btn-sm" onclick="bulkDelete(true)">
                <i class="fa fa-trash"></i> সব মেসেজ ডিলিট ({{ $messeges->total() }})
            </button>
            @endif
            <form id="bulk-delete-form" action="{{ route('admin.message.bulk_delete') }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="all" id="bulk-delete-all" value="0">
                <div id="bulk-delete-ids"></div>
            </form>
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
                    <th width="3%" class="text-center"><input type="checkbox" id="select-all"></th>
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
                            <td class="text-center"><input type="checkbox" class="message-check" value="{{ $messege->id }}"></td>
                            <td>{{ $messeges->firstItem() + $key }}</td>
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
    function updateSelected() {
        var n = document.querySelectorAll('.message-check:checked').length;
        document.getElementById('selected-count').textContent = n;
        document.getElementById('delete-selected-btn').disabled = n === 0;
    }

    document.getElementById('select-all').addEventListener('change', function () {
        var checked = this.checked;
        document.querySelectorAll('.message-check').forEach(function (cb) { cb.checked = checked; });
        updateSelected();
    });

    document.querySelectorAll('.message-check').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var all = document.querySelectorAll('.message-check');
            var checked = document.querySelectorAll('.message-check:checked');
            document.getElementById('select-all').checked = all.length > 0 && all.length === checked.length;
            updateSelected();
        });
    });

    function bulkDelete(all) {
        var checked = document.querySelectorAll('.message-check:checked');
        if (!all && checked.length === 0) return;

        swal({
            title: 'Are you sure?',
            text: all ? 'সব মেসেজ ডিলিট হয়ে যাবে, আর ফেরত আনা যাবে না!' : checked.length + ' টি মেসেজ ডিলিট হয়ে যাবে, আর ফেরত আনা যাবে না!',
            type: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'No, cancel!',
            confirmButtonClass: 'btn btn-success',
            cancelButtonClass: 'btn btn-danger',
            buttonsStyling: false,
            reverseButtons: true
        }).then(function (result) {
            if (!result.value) return;
            document.getElementById('bulk-delete-all').value = all ? 1 : 0;
            var box = document.getElementById('bulk-delete-ids');
            box.innerHTML = '';
            if (!all) {
                checked.forEach(function (cb) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    box.appendChild(input);
                });
            }
            document.getElementById('bulk-delete-form').submit();
        });
    }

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