@extends('layouts.backend.app')

@section('title','Dashboard')

@push('css')
<style>
    .db { --g: #1f7a3f; --g-soft: #e8f5ec; --ink: #111827; --muted: #6b7280; --line: #e5e7eb; --bg: #f6f8f7;
          padding: 22px 4px 30px; color: var(--ink); }
    .db * { box-sizing: border-box; }
    .db a { text-decoration: none; }

    /* header */
    .db-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;
               background: linear-gradient(135deg, #1f7a3f 0%, #2f9a57 100%); color: #fff;
               border-radius: 14px; padding: 22px 26px; margin-bottom: 20px; box-shadow: 0 8px 24px rgba(31,122,63,.18); }
    .db-head h1 { font-size: 22px; font-weight: 700; margin: 0 0 4px; color: #fff; }
    .db-head p { margin: 0; opacity: .85; font-size: 13px; }
    .db-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .db-actions a { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.16); color: #fff;
                    border: 1px solid rgba(255,255,255,.28); padding: 8px 13px; border-radius: 9px; font-size: 13px; font-weight: 600;
                    transition: background .15s; }
    .db-actions a:hover { background: rgba(255,255,255,.28); color: #fff; }
    .db-actions .n { background: #fff; color: var(--g); border-radius: 10px; padding: 0 7px; font-size: 11px; }

    /* cards */
    .db-grid { display: grid; gap: 16px; }
    .db-kpis { grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); margin-bottom: 18px; }
    .db-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 18px 20px;
               box-shadow: 0 1px 2px rgba(17,24,39,.04); }
    .db-kpi { position: relative; overflow: hidden; }
    .db-kpi .ico { width: 42px; height: 42px; border-radius: 11px; display: flex; align-items: center; justify-content: center;
                   font-size: 18px; margin-bottom: 12px; }
    .db-kpi .lbl { font-size: 13px; color: var(--muted); font-weight: 500; }
    .db-kpi .val { font-size: 26px; font-weight: 800; letter-spacing: -.5px; margin: 2px 0 6px; line-height: 1.2; }
    .db-kpi .sub { font-size: 12px; color: var(--muted); }
    .db-kpi a.stretch::after { content: ""; position: absolute; inset: 0; }
    .db-kpi:hover { border-color: #cfe7d6; }
    .trend { display: inline-flex; align-items: center; gap: 3px; font-weight: 700; font-size: 12px; padding: 2px 7px; border-radius: 20px; }
    .trend.up { color: #15803d; background: #dcfce7; }
    .trend.down { color: #b91c1c; background: #fee2e2; }
    .trend.flat { color: var(--muted); background: #f3f4f6; }
    .t-green { background: var(--g-soft); color: var(--g); }
    .t-blue { background: #e0edff; color: #1d4ed8; }
    .t-amber { background: #fff4db; color: #b45309; }
    .t-red { background: #fde8e8; color: #b91c1c; }
    .t-violet { background: #efe9ff; color: #6d28d9; }

    .db-title { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .db-title h3 { font-size: 15px; font-weight: 700; margin: 0; }
    .db-title a, .db-title span { font-size: 12px; color: var(--muted); }
    .db-title a:hover { color: var(--g); }

    .db-two { grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr); margin-bottom: 18px; }
    /* grid item যেন ভেতরের table/nowrap কনটেন্টের জন্য স্ক্রিনের বাইরে না যায় */
    .db-grid > * { min-width: 0; }
    @media (max-width: 991px) { .db-two { grid-template-columns: minmax(0, 1fr); } }

    /* week chart */
    .db-chart { display: flex; flex-direction: column; }
    .wk { display: flex; align-items: flex-end; gap: 12px; flex: 1; min-height: 200px; padding-top: 10px; }
    .wk-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; }
    .wk-amt { font-size: 11px; color: var(--muted); margin-bottom: 5px; white-space: nowrap; }
    .wk-bar { width: 100%; max-width: 46px; border-radius: 8px 8px 3px 3px; background: linear-gradient(180deg, #34a465, #1f7a3f);
              min-height: 4px; transition: opacity .15s; }
    .wk-bar.zero { background: #e5e7eb; }
    .wk-col:last-child .wk-bar { background: linear-gradient(180deg, #f59e0b, #d97706); }
    .wk-col:hover .wk-bar { opacity: .85; }
    .wk-day { font-size: 12px; font-weight: 600; margin-top: 8px; }
    .wk-day small { display: block; font-weight: 400; color: var(--muted); font-size: 10px; text-align: center; }

    /* pipeline */
    .pipe a { display: block; padding: 9px 0; border-bottom: 1px dashed var(--line); color: var(--ink); }
    .pipe a:last-child { border-bottom: 0; }
    .pipe a:hover { color: var(--g); }
    .pipe .row1 { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; }
    .pipe .row1 i { width: 18px; color: var(--muted); }
    .pipe .bar { height: 6px; background: #f1f5f3; border-radius: 6px; margin-top: 6px; overflow: hidden; }
    .pipe .bar span { display: block; height: 100%; border-radius: 6px; }

    /* recent orders */
    .ro { width: 100%; border-collapse: collapse; font-size: 13px; }
    .ro th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: .4px; color: var(--muted);
             font-weight: 600; padding: 0 10px 8px; border-bottom: 1px solid var(--line); }
    .ro td { padding: 10px; border-bottom: 1px solid #f1f2f4; vertical-align: middle; }
    .ro tr:last-child td { border-bottom: 0; }
    .ro tbody tr { cursor: pointer; transition: background .12s; }
    .ro tbody tr:hover { background: #f8fbf9; }
    .ro .who { font-weight: 600; }
    .ro .who small { display: block; font-weight: 400; color: var(--muted); }
    .pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 20px; white-space: nowrap; }
    .p-Pending { background: #fff4db; color: #b45309; }
    .p-Confirmed { background: #e0edff; color: #1d4ed8; }
    .p-Delivered { background: #efe9ff; color: #6d28d9; }
    .p-Successed { background: #dcfce7; color: #15803d; }
    .p-Return, .p-Refund { background: #f3f4f6; color: #4b5563; }
    .p-Canceled { background: #fde8e8; color: #b91c1c; }
    .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 4px; }
    .dot.low { background: #16a34a; } .dot.medium { background: #f59e0b; } .dot.high { background: #dc2626; }

    /* side lists */
    .mini { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .mini a { display: block; border: 1px solid var(--line); border-radius: 11px; padding: 12px; color: var(--ink); transition: border-color .15s; }
    .mini a:hover { border-color: #b7dcc3; }
    .mini i { color: var(--g); font-size: 16px; }
    .mini b { display: block; font-size: 20px; margin-top: 6px; }
    .mini small { color: var(--muted); font-size: 12px; }
    .ls a { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px dashed var(--line); color: var(--ink); font-size: 13px; }
    .ls a:last-child { border-bottom: 0; }
    .ls .q { font-weight: 700; font-size: 12px; padding: 2px 8px; border-radius: 20px; }
    .ls .q0 { background: #fde8e8; color: #b91c1c; } .ls .q1 { background: #fff4db; color: #b45309; }
    .empty { color: var(--muted); font-size: 13px; text-align: center; padding: 18px 0; }

    /* mobile */
    @media (max-width: 575px) {
        .db { padding: 12px 0 20px; }
        .db-grid { gap: 12px; }
        .db-head { padding: 16px; border-radius: 12px; margin-bottom: 14px; }
        .db-head h1 { font-size: 18px; }
        .db-actions { width: 100%; }
        .db-actions a { flex: 1 1 auto; justify-content: center; padding: 7px 10px; font-size: 12px; }
        .db-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-bottom: 12px; }
        .db-two { margin-bottom: 12px; }
        .db-card { padding: 14px; border-radius: 12px; }
        .db-kpi .ico { width: 34px; height: 34px; font-size: 15px; margin-bottom: 8px; }
        .db-kpi .val { font-size: 20px; }
        .db-kpi .sub { font-size: 11px; }
        .wk { gap: 5px; min-height: 170px; }
        .wk-amt { font-size: 9px; }
        .wk-day { font-size: 11px; }
        .wk-day small { display: none; }
        /* recent orders: table কে card list বানানো */
        .ro thead { display: none; }
        .ro, .ro tbody, .ro tr, .ro td { display: block; width: 100%; }
        .ro tr { display: grid; grid-template-columns: 1fr auto; gap: 2px 10px; padding: 10px 0; border-bottom: 1px solid #f1f2f4; }
        .ro tr:last-child { border-bottom: 0; }
        .ro td { padding: 0; border: 0; width: auto; }
        .ro td:nth-child(3), .ro td:nth-child(4), .ro td:nth-child(5) { text-align: right; }
        .ro td:nth-child(5) { grid-column: 2; font-size: 11px; }
        .mini b { font-size: 18px; }
    }
    @media (max-width: 359px) { .db-kpis { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@section('content')
@php
    $hour = now()->hour;
    $greet = $hour < 12 ? 'শুভ সকাল' : ($hour < 17 ? 'শুভ দুপুর' : ($hour < 20 ? 'শুভ সন্ধ্যা' : 'শুভ রাত্রি'));
    $count = function ($s) use ($statusCounts) { return isset($statusCounts[$s]) ? (int) $statusCounts[$s] : 0; };
    $trend = function ($now, $before) {
        if ($before <= 0) { return $now > 0 ? ['up', 'নতুন'] : ['flat', '—']; }
        $pct = round(($now - $before) * 100 / $before);
        return [$pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat'), ($pct > 0 ? '+' : '') . $pct . '%'];
    };
    $tToday = $trend($todaySale->t, $yesterdaySale->t);
    $tMonth = $trend($monthSale->t, $lastMonthSale->t);
    $pending = $count('Pending');
    $canOrders = staff_can('orders');
    $canReports = staff_can('reports');
    $canProducts = staff_can('products');
@endphp

<div class="db">
    <div class="db-head">
        <div>
            <h1>{{ $greet }}, {{ Auth::user()->name }} 👋</h1>
            <p>{{ now()->format('l, d F Y') }} · আপনার দোকানের আজকের অবস্থা এক নজরে</p>
        </div>
        <div class="db-actions">
            @if ($canOrders)
                <a href="{{ route('admin.pending_order') }}"><i class="fa fa-clock-o"></i> Pending অর্ডার @if ($pending)<span class="n">{{ $pending }}</span>@endif</a>
            @endif
            @if ($canProducts)
                <a href="{{ route('admin.product.create') }}"><i class="fa fa-plus"></i> নতুন প্রোডাক্ট</a>
            @endif
            @if ($canReports)
                <a href="{{ route('admin.report') }}"><i class="fa fa-line-chart"></i> রিপোর্ট</a>
            @endif
            <a href="{{ route('home') }}" target="_blank"><i class="fa fa-external-link"></i> ওয়েবসাইট</a>
        </div>
    </div>

    <div class="db-grid db-kpis">
        @if ($canReports)
            <div class="db-card db-kpi">
                <div class="ico t-green"><i class="fa fa-money"></i></div>
                <div class="lbl">আজকের বিক্রি</div>
                <div class="val">৳{{ number_format($todaySale->t) }}</div>
                <div class="sub"><span class="trend {{ $tToday[0] }}">{{ $tToday[1] }}</span> গতকাল এই সময়ের তুলনায় · {{ $todaySale->c }}টি অর্ডার</div>
                <a class="stretch" href="{{ route('admin.report', ['range' => 'today']) }}"></a>
            </div>
            <div class="db-card db-kpi">
                <div class="ico t-blue"><i class="fa fa-calendar"></i></div>
                <div class="lbl">এই মাসের বিক্রি</div>
                <div class="val">৳{{ number_format($monthSale->t) }}</div>
                <div class="sub"><span class="trend {{ $tMonth[0] }}">{{ $tMonth[1] }}</span> গত মাসের একই সময়ের তুলনায় · {{ $monthSale->c }}টি অর্ডার</div>
                <a class="stretch" href="{{ route('admin.report') }}"></a>
            </div>
        @endif
        @if ($canOrders)
            <div class="db-card db-kpi">
                <div class="ico t-amber"><i class="fa fa-hourglass-half"></i></div>
                <div class="lbl">কনফার্ম করা বাকি</div>
                <div class="val">{{ $pending }}</div>
                <div class="sub">Pending অর্ডার · মোট {{ number_format($allorder) }}টি অর্ডার</div>
                <a class="stretch" href="{{ route('admin.pending_order') }}"></a>
            </div>
            <div class="db-card db-kpi">
                <div class="ico t-red"><i class="fa fa-shield"></i></div>
                <div class="lbl">ঝুঁকিপূর্ণ অর্ডার</div>
                <div class="val" style="{{ $riskyPending ? 'color:#b91c1c' : '' }}">{{ $riskyPending }}</div>
                <div class="sub">{{ $riskyPending ? 'কনফার্মের আগে ফোন করে নিন' : 'চলমান অর্ডারে কোনো ঝুঁকি নেই' }}</div>
                <a class="stretch" href="{{ route('admin.all_order') }}"></a>
            </div>
        @endif
    </div>

    @if ($canReports || $canOrders)
    <div class="db-grid db-two">
        @if ($canReports)
            <div class="db-card db-chart">
                <div class="db-title">
                    <h3>গত ৭ দিনের বিক্রি</h3>
                    <span>মোট ৳{{ number_format($weekTotal) }}</span>
                </div>
                <div class="wk">
                    @foreach ($week as $d)
                        <div class="wk-col" title="{{ $d['date'] }}: ৳{{ number_format($d['total']) }} ({{ $d['count'] }}টি অর্ডার)">
                            <div class="wk-amt">{{ $d['total'] > 0 ? '৳' . number_format($d['total']) : '' }}</div>
                            <div class="wk-bar {{ $d['total'] > 0 ? '' : 'zero' }}" style="height: {{ $weekMax > 0 ? max(3, round($d['total'] * 78 / $weekMax)) : 3 }}%;"></div>
                            <div class="wk-day">{{ $loop->last ? 'আজ' : $d['label'] }}<small>{{ $d['date'] }}</small></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($canOrders)
            <div class="db-card">
                <div class="db-title">
                    <h3>অর্ডার পাইপলাইন</h3>
                    <a href="{{ route('admin.all_order') }}">সব অর্ডার →</a>
                </div>
                @php
                    $pipe = [
                        ['Pending', 'fa-clock-o', '#f59e0b', route('admin.pending_order')],
                        ['Confirmed', 'fa-check', '#3b82f6', route('admin.confirmed_order')],
                        ['Delivered', 'fa-truck', '#8b5cf6', route('admin.delivered_order')],
                        ['Successed', 'fa-check-circle', '#16a34a', route('admin.successed_order')],
                        ['Return', 'fa-undo', '#6b7280', route('admin.processing_order')],
                        ['Canceled', 'fa-times-circle', '#dc2626', route('admin.canceled_order')],
                    ];
                @endphp
                <div class="pipe">
                    @foreach ($pipe as $p)
                        <a href="{{ $p[3] }}">
                            <div class="row1"><span><i class="fa {{ $p[1] }}"></i> {{ $p[0] == 'Delivered' ? 'Delivered (কুরিয়ারে)' : $p[0] }}</span><span>{{ $count($p[0]) }}</span></div>
                            <div class="bar"><span style="width: {{ $allorder ? round($count($p[0]) * 100 / $allorder) : 0 }}%; background: {{ $p[2] }};"></span></div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
    @endif

    <div class="db-grid db-two">
        @if ($canOrders)
            <div class="db-card">
                <div class="db-title">
                    <h3>সাম্প্রতিক অর্ডার</h3>
                    <a href="{{ route('admin.all_order') }}">সব দেখুন →</a>
                </div>
                @if ($recentOrders->count())
                    <div class="table-responsive">
                        <table class="ro">
                            <thead>
                                <tr><th>অর্ডার</th><th>গ্রাহক</th><th>মোট</th><th>স্ট্যাটাস</th><th>সময়</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $o)
                                    <tr onclick="window.location='{{ route('admin.order_view', $o->id) }}'">
                                        <td><strong>{{ $o->order_code }}</strong>@if ($o->source == 'landing')<br><small class="text-muted">Landing</small>@endif</td>
                                        <td class="who"><span class="dot {{ $o->riskLevel() }}" title="Risk {{ $o->risk_score }}"></span>{{ $o->name }}<small>{{ $o->phone }}</small></td>
                                        <td><strong>৳{{ number_format($o->total) }}</strong></td>
                                        <td><span class="pill p-{{ $o->order_status }}">{{ $o->order_status }}</span></td>
                                        <td class="text-muted" style="white-space:nowrap;">{{ $o->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty">এখনো কোনো অর্ডার নেই</div>
                @endif
            </div>
        @endif

        <div class="db-grid" style="align-content:start;">
            <div class="db-card">
                <div class="db-title"><h3>এক নজরে</h3></div>
                <div class="mini">
                    <a href="{{ $canProducts ? route('admin.product.index') : '#' }}"><i class="fa fa-cubes"></i><b>{{ number_format($product) }}</b><small>প্রোডাক্ট ({{ $activeProducts }} Active)</small></a>
                    <a href="{{ $canProducts ? route('admin.landing.index') : '#' }}"><i class="fa fa-bullhorn"></i><b>{{ number_format($landingPages) }}</b><small>Active Landing page</small></a>
                    <a href="{{ staff_can('customers') ? route('admin.member') : '#' }}"><i class="fa fa-users"></i><b>{{ number_format($users) }}</b><small>রেজিস্টার্ড গ্রাহক</small></a>
                    <a href="{{ staff_can('customers') ? route('admin.message.index') : '#' }}"><i class="fa fa-envelope-o"></i><b>{{ number_format($messeges) }}</b><small>মেসেজ</small></a>
                </div>
            </div>

            @if ($canProducts)
                <div class="db-card">
                    <div class="db-title">
                        <h3>স্টক কম</h3>
                        <a href="{{ route('admin.product.index') }}">প্রোডাক্ট →</a>
                    </div>
                    <div class="ls">
                        @forelse ($lowStock as $p)
                            <a href="{{ route('admin.product.edit', $p->id) }}">
                                <span>{{ str_limit($p->title, 34) }}</span>
                                <span class="q {{ $p->stock <= 0 ? 'q0' : 'q1' }}">{{ $p->stock <= 0 ? 'শেষ' : $p->stock . ' পিস' }}</span>
                            </a>
                        @empty
                            <div class="empty">কোনো প্রোডাক্টের স্টক কম নেই<br><small>প্রোডাক্টে "Stock quantity" দিলে এখানে সতর্কতা দেখাবে</small></div>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
