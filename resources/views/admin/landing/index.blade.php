@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6">
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-6 col-sm-6 col-md-6 text-right">
            <a class="btn btn-primary btn-xs" href="{{ route('admin.product.index') }}">Product List (create from here)</a>
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th width="5%">SL</th>
                    <th>Product</th>
                    <th>Page URL</th>
                    <th width="8%">Views</th>
                    <th width="8%">Status</th>
                    <th width="14%" class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($pages as $key => $p)
                    <tr>
                        <td>{{ $pages->firstItem() + $key }}</td>
                        <td>{{ $p->Product ? $p->Product->title : '-' }}</td>
                        <td><a href="{{ route('landing.show', $p->slug) }}" target="_blank">{{ route('landing.show', $p->slug) }}</a></td>
                        <td>{{ $p->views }}</td>
                        <td>{{ $p->status }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.landing.edit', $p->product_id) }}" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                            <form action="{{ route('admin.landing.destroy', $p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this landing page?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No landing page yet.</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $pages->links() }}
        </div>
    </div>
</div>
@endsection
