@extends('layouts.backend.app')

@section('title', $title)

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-sm-4"><h4 class="box-title">{{ $title }}</h4></div>
        <div class="col-sm-8 text-right">
            <form action="{{ route('admin.fraud.index') }}" method="GET" class="form-inline">
                <input type="text" name="search" class="form-control input-sm" placeholder="নম্বর / IP" value="{{ $search }}">
                <button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
            </form>
        </div>
    </div>
</div>

<div class="white-box">
    <form action="{{ route('admin.fraud.block') }}" method="POST" class="form-inline" style="margin-bottom:15px;">
        @csrf
        <input type="text" name="phone" class="form-control input-sm" placeholder="মোবাইল নম্বর" value="{{ old('phone') }}">
        <span class="text-muted">অথবা</span>
        <input type="text" name="ip" class="form-control input-sm" placeholder="IP address" value="{{ old('ip') }}">
        <input type="text" name="reason" class="form-control input-sm" placeholder="কারণ" value="{{ old('reason') }}" style="width:260px;">
        <button class="btn btn-danger btn-sm"><i class="fa fa-ban"></i> Block</button>
    </form>
    @if ($errors->any())
        <div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="5%">SL</th>
                    <th>Phone</th>
                    <th>IP</th>
                    <th>Reason</th>
                    <th>Blocked by</th>
                    <th>Date</th>
                    <th width="10%" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blocked as $key => $b)
                    <tr>
                        <td>{{ $blocked->firstItem() + $key }}</td>
                        <td>
                            {{ $b->phone }}
                            @if ($b->phone)
                                <a href="{{ route('admin.order_search', ['search' => $b->phone]) }}" class="btn btn-default btn-xs">অর্ডার</a>
                            @endif
                        </td>
                        <td>{{ $b->ip }}</td>
                        <td>{{ $b->reason }}</td>
                        <td>{{ optional($b->blocker)->name }}</td>
                        <td>{{ $b->created_at->format('d-m-Y h:i A') }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.fraud.unblock', $b->id) }}" method="POST" onsubmit="return confirm('Unblock করবেন?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-success btn-xs">Unblock</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">কোনো নম্বর block করা নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $blocked->links() }}
    </div>
</div>
@endsection
