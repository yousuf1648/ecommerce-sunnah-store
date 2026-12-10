@extends('layouts.backend.app')

@section('title', $title)

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-sm-6"><h4 class="box-title">{{ $title }}</h4></div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('admin.staff.create') }}" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> নতুন Staff</a>
        </div>
    </div>
</div>

<div class="white-box">
    <p class="text-muted">Staff নিজের ফোন নম্বর/ইমেইল ও পাসওয়ার্ড দিয়ে লগইন করে শুধু অনুমতি দেওয়া অংশগুলো দেখতে পারবে। কুরিয়ার সেটিং ও Staff ম্যানেজমেন্ট শুধু আপনি (Admin) দেখতে পারবেন।</p>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="5%">SL</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Permissions</th>
                    <th width="12%" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staff as $i => $u)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->phone }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @forelse ($u->permissionList() as $perm)
                                <span class="label label-info" style="display:inline-block;margin:1px;">{{ $perm }}</span>
                            @empty
                                <span class="text-muted">শুধু Dashboard</span>
                            @endforelse
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.staff.edit', $u->id) }}" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                            <form action="{{ route('admin.staff.destroy', $u->id) }}" method="POST" style="display:inline" onsubmit="return confirm('{{ $u->name }}-এর account মুছে ফেলবেন?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">এখনো কোনো Staff নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
