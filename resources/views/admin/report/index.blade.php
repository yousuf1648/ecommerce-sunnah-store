@extends('layouts.backend.app')

@section('title', $title)

@push('css')
<style>
    .rp-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 12px; margin-bottom: 18px; }
    .rp-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px 16px; }
    .rp-card .k { font-size: 12px; color: #6b7280; }
    .rp-card .v { font-size: 22px; font-weight: 700; color: #111827; margin-top: 4px; }
    .rp-card .s { font-size: 11px; color: #6b7280; margin-top: 2px; }
    .rp-chart { display: flex; align-items: flex-end; gap: 3px; height: 180px; padding: 8px 4px 0; border-bottom: 1px solid #d1d5db; overflow-x: auto; }
    .rp-bar { flex: 1 0 10px; min-width: 10px; background: #16a34a; border-radius: 3px 3px 0 0; position: relative; }
    .rp-bar:hover { background: #15803d; }
    .rp-axis { display: flex; justify-content: space-between; font-size: 11px; color: #6b7280; margin-top: 4px; }
    .rp-range a { margin: 0 2px 4px 0; }
</style>
@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-md-4"><h4 class="box-title">{{ $title }}</h4>
            <small class="text-muted">{{ $from->format('d M Y') }} — {{ $to->format('d M Y') }}</small>
        </div>
        <div class="col-md-8 text-right rp-range">
            @foreach (['today' => 'আজ', 'yesterday' => 'গতকাল', '7_days' => '৭ দিন', '30_days' => '৩০ দিন', 'this_month' => 'এই মাস', 'last_month' => 'গত মাস'] as $key => $label)
                <a href="{{ route('admin.report', ['range' => $key]) }}" class="btn btn-sm {{ $range == $key ? 'btn-success' : 'btn-default' }}">{{ $label }}</a>
            @endforeach
            <form action="{{ route('admin.report') }}" method="GET" style="display:inline-block;">
                <input type="hidden" name="range" value="custom">
                <input type="date" name="from" value="{{ $from->toDateString() }}">
                <input type="date" name="to" value="{{ $to->toDateString() }}">
                <button class="btn btn-sm {{ $range == 'custom' ? 'btn-success' : 'btn-default' }}">দেখুন</button>
            </form>
        </div>
    </div>
</div>

@php
    $successRate = ($summary->successed + $summary->lost) > 0 ? round($summary->successed * 100 / ($summary->successed + $summary->lost)) : null;
@endphp
<div class="rp-cards">
    <div class="rp-card"><div class="k">মোট অর্ডার</div><div class="v">{{ number_format($summary->orders) }}</div><div class="s">বাতিল/ফেরত বাদে {{ number_format($summary->valid_orders) }}টি</div></div>
    <div class="rp-card"><div class="k">মোট বিক্রি</div><div class="v">{{ number_format($summary->sales) }}৳</div><div class="s">বাতিল/ফেরত/রিফান্ড বাদে</div></div>
    <div class="rp-card"><div class="k">টাকা হাতে এসেছে (Successed)</div><div class="v">{{ number_format($summary->collected) }}৳</div><div class="s">{{ number_format($summary->successed) }}টি অর্ডার</div></div>
    <div class="rp-card"><div class="k">গড় অর্ডার</div><div class="v">{{ $summary->valid_orders ? number_format($summary->sales / $summary->valid_orders) : 0 }}৳</div><div class="s">ডেলিভারি চার্জ {{ number_format($summary->shipping) }}৳</div></div>
    <div class="rp-card"><div class="k">অগ্রিম পাওয়া</div><div class="v">{{ number_format($summary->advance) }}৳</div></div>
    <div class="rp-card"><div class="k">বাতিল/ফেরত</div><div class="v" style="color:#dc2626">{{ number_format($summary->lost) }}</div><div class="s">@if ($successRate !== null) ডেলিভারি সফলতা {{ $successRate }}% @endif</div></div>
    <div class="rp-card"><div class="k">ঝুঁকিপূর্ণ অর্ডার</div><div class="v" style="color:#d97706">{{ number_format($summary->risky) }}</div><div class="s">Risk score ৫০+</div></div>
</div>

<div class="white-box">
    <h4>দিনভিত্তিক বিক্রি</h4>
    @if ($maxDay > 0)
        <div class="rp-chart">
            @foreach ($days as $d => $v)
                <div class="rp-bar" style="height: {{ max(2, round($v['total'] * 100 / $maxDay)) }}%;"
                     title="{{ \Carbon\Carbon::parse($d)->format('d M') }}: {{ number_format($v['total']) }}৳ ({{ $v['count'] }}টি অর্ডার)"></div>
            @endforeach
        </div>
        <div class="rp-axis">
            <span>{{ \Carbon\Carbon::parse(array_keys($days)[0])->format('d M') }}</span>
            <span>সর্বোচ্চ দিন: {{ number_format($maxDay) }}৳</span>
            <span>{{ \Carbon\Carbon::parse(array_keys($days)[count($days) - 1])->format('d M') }}</span>
        </div>
    @else
        <p class="text-muted">এই সময়ে কোনো বিক্রি নেই।</p>
    @endif
</div>

<div class="row">
    <div class="col-md-6">
        <div class="white-box">
            <h4>স্ট্যাটাস অনুযায়ী</h4>
            <table class="table table-bordered">
                <thead><tr><th>Status</th><th class="text-right">অর্ডার</th><th class="text-right">টাকা</th></tr></thead>
                <tbody>
                    @foreach (App\Services\OrderStatus::ALL as $s)
                        <tr>
                            <td><a href="{{ route('admin.order_search', ['order_status' => $s, 'from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">{{ $s }}</a></td>
                            <td class="text-right">{{ isset($byStatus[$s]) ? number_format($byStatus[$s]->c) : 0 }}</td>
                            <td class="text-right">{{ isset($byStatus[$s]) ? number_format($byStatus[$s]->t) : 0 }}৳</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4>কোথা থেকে অর্ডার এসেছে</h4>
            <table class="table table-bordered">
                <thead><tr><th>Source</th><th class="text-right">অর্ডার</th><th class="text-right">বিক্রি</th></tr></thead>
                <tbody>
                    @forelse ($bySource as $row)
                        <tr>
                            <td>{{ $row->source == 'landing' ? 'Landing page' : 'Website' }}</td>
                            <td class="text-right">{{ number_format($row->c) }}</td>
                            <td class="text-right">{{ number_format($row->t) }}৳</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">কোনো বিক্রি নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="white-box">
            <h4>সবচেয়ে বেশি বিক্রি (Top 10)</h4>
            <table class="table table-bordered">
                <thead><tr><th>#</th><th>Product</th><th class="text-right">Qty</th><th class="text-right">টাকা</th></tr></thead>
                <tbody>
                    @forelse ($topProducts as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $p->title }}</td>
                            <td class="text-right">{{ number_format($p->qty) }}</td>
                            <td class="text-right">{{ number_format($p->amount) }}৳</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">কোনো বিক্রি নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="white-box">
    <h4>Landing page পারফরম্যান্স</h4>
    <p class="text-muted" style="margin-top:-6px;">ভিজিট শুরু থেকে মোট; অর্ডার ও বিক্রি উপরের সময়ের।</p>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr><th>Page</th><th>Product</th><th class="text-right">ভিজিট</th><th class="text-right">অর্ডার</th><th class="text-right">Conversion</th><th class="text-right">সফল</th><th class="text-right">বিক্রি</th></tr>
            </thead>
            <tbody>
                @forelse ($landingPages as $lp)
                    @php $o = isset($landingOrders[$lp->id]) ? $landingOrders[$lp->id] : null; @endphp
                    <tr>
                        <td><a href="{{ route('landing.show', $lp->slug) }}" target="_blank">{{ $lp->slug }}</a> @if ($lp->status != 'Active') <span class="label label-default">Inactive</span> @endif</td>
                        <td>{{ $lp->Product ? $lp->Product->title : '-' }}</td>
                        <td class="text-right">{{ number_format($lp->views) }}</td>
                        <td class="text-right">{{ $o ? number_format($o->c) : 0 }}</td>
                        <td class="text-right">{{ $lp->views > 0 && $o ? round($o->c * 100 / $lp->views, 1) : 0 }}%</td>
                        <td class="text-right">{{ $o ? number_format($o->s) : 0 }}</td>
                        <td class="text-right">{{ $o ? number_format($o->t) : 0 }}৳</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">কোনো landing page নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
