@extends('layouts.backend.app')

@section('title', $title)

@section('content')
<div class="bg-title">
    <h4 class="box-title">{{ $title }}</h4>
</div>

<div class="row">
    <div class="col-md-8">
        <form action="{{ $user->exists ? route('admin.staff.update', $user->id) : route('admin.staff.store') }}" method="POST" class="white-box">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            @if ($errors->any())
                <div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif

            <div class="form-group">
                <label>নাম *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required maxlength="100">
            </div>
            <div class="row">
                <div class="col-sm-6 form-group">
                    <label>মোবাইল নম্বর * <small class="text-muted">(লগইনে লাগবে)</small></label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required placeholder="01XXXXXXXXX">
                </div>
                <div class="col-sm-6 form-group">
                    <label>ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 form-group">
                    <label>পাসওয়ার্ড {{ $user->exists ? '(বদলাতে না চাইলে খালি রাখুন)' : '*' }}</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password" {{ $user->exists ? '' : 'required' }} minlength="6">
                </div>
                <div class="col-sm-6 form-group">
                    <label>পাসওয়ার্ড আবার</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <label>অনুমতি</label>
            @php $current = old('permissions', $user->permissionList()); @endphp
            @foreach (staff_permissions() as $key => $label)
                <div class="checkbox" style="margin:4px 0;">
                    <label>
                        <input type="checkbox" name="permissions[]" value="{{ $key }}" @if (in_array($key, (array) $current)) checked @endif>
                        <strong>{{ $key }}</strong> — {{ $label }}
                    </label>
                </div>
            @endforeach

            <div style="margin-top:15px;">
                <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Save</button>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
