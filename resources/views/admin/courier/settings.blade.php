@extends('layouts.backend.app')

@section('title', $title)

@section('content')
<div class="bg-title">
    <h4 class="box-title">{{ $title }}</h4>
</div>

<div class="row">
    <div class="col-md-7">
        <form action="{{ route('admin.courier_settings.save') }}" method="POST" class="white-box">
            @csrf
            <h4><i class="fa fa-truck"></i> Steadfast Courier</h4>
            <p class="text-muted">
                Steadfast merchant panel → API section থেকে API Key ও Secret Key নিয়ে এখানে বসান।
                এরপর অর্ডার লিস্ট বা অর্ডার ডিটেইলস থেকে এক ক্লিকে পার্সেল বুক করা যাবে।
            </p>
            @if ($website->steadfast_api_key && $website->steadfast_secret_key)
                <div class="alert {{ $balance === null ? 'alert-danger' : 'alert-success' }}">
                    @if ($balance === null)
                        Steadfast-এর সাথে সংযোগ হয়নি। Key দুটো আবার দেখুন।
                    @else
                        সংযোগ ঠিক আছে। Steadfast balance: <strong>{{ number_format($balance) }}৳</strong>
                    @endif
                </div>
            @endif

            <div class="form-group">
                <label>API Key</label>
                <input type="text" name="steadfast_api_key" class="form-control" value="{{ old('steadfast_api_key', $website->steadfast_api_key) }}" autocomplete="off">
            </div>
            <div class="form-group">
                <label>Secret Key</label>
                <input type="password" name="steadfast_secret_key" class="form-control" autocomplete="new-password"
                       placeholder="{{ $website->steadfast_secret_key ? '•••••••• (সংরক্ষিত আছে; বদলাতে চাইলে নতুনটি লিখুন)' : '' }}">
                @if ($website->steadfast_secret_key)
                    <label style="font-weight:normal;margin-top:4px;"><input type="checkbox" name="remove_secret" value="1"> Secret Key মুছে ফেলুন</label>
                @endif
            </div>

            <hr>
            <h4><i class="fa fa-shield"></i> Fake order protection</h4>
            <div class="form-group">
                <label>একটি নম্বর থেকে ২৪ ঘণ্টায় সর্বোচ্চ অর্ডার</label>
                <input type="number" min="0" max="100" name="fraud_phone_limit" class="form-control" value="{{ old('fraud_phone_limit', $website->fraud_phone_limit) }}" required>
                <small class="text-muted">০ দিলে কোনো সীমা থাকবে না। একই IP থেকে এর ৩ গুণ পর্যন্ত অর্ডার নেওয়া হয় (মোবাইল ডেটায় অনেকে একই IP শেয়ার করেন)।</small>
            </div>

            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Save</button>
        </form>
    </div>

    <div class="col-md-5">
        <div class="white-box">
            <h4>Fake order কীভাবে ধরা হয়</h4>
            <ul style="padding-left:18px;">
                <li><strong>Block list:</strong> Block করা নম্বর বা IP থেকে অর্ডার নেওয়াই হয় না। <a href="{{ route('admin.fraud.index') }}">Blocked নম্বর</a></li>
                <li><strong>সীমা:</strong> উপরের সীমার বেশি অর্ডার এলে আটকানো হয়।</li>
                <li><strong>মোবাইল নম্বর যাচাই:</strong> সঠিক বাংলাদেশি নম্বর (01XXXXXXXXX) ছাড়া অর্ডার হয় না।</li>
                <li><strong>Risk score:</strong> প্রতিটি অর্ডারে নিজে থেকে একটি স্কোর বসে —
                    আগে বাতিল/ফেরত (+৪০), একই IP থেকে ভিন্ন নম্বর (+৩০), চলমান আরেকটি অর্ডার (+২০),
                    অসম্পূর্ণ ঠিকানা (+১৫), সন্দেহজনক নাম (+১০), আগে সফল ডেলিভারি (−৩০), অগ্রিম পেমেন্ট (−৪০)।
                    <br><span class="label label-success">০–১৯ নিরাপদ</span>
                    <span class="label label-warning">২০–৪৯ সন্দেহজনক</span>
                    <span class="label label-danger">৫০+ ঝুঁকিপূর্ণ</span>
                </li>
            </ul>
            <p class="text-muted">ঝুঁকিপূর্ণ অর্ডারে কনফার্ম করার আগে ফোন করে নিন অথবা অগ্রিম ডেলিভারি চার্জ চেয়ে নিন।</p>
        </div>
    </div>
</div>
@endsection
