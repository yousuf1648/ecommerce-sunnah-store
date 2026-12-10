@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')
<style>
    .order-actions { display: flex; flex-direction: column; align-items: center; gap: 6px; }
    .order-actions .btn, .order-actions form .btn { width: 92px; padding: 5px 8px; font-size: 12px; font-weight: 600; line-height: 1.3; border-radius: 4px; margin: 0; white-space: nowrap; box-shadow: 0 1px 2px rgba(0,0,0,.12); transition: transform .15s, box-shadow .15s; }
    .order-actions .btn:hover { transform: translateY(-1px); box-shadow: 0 3px 6px rgba(0,0,0,.18); }
    .order-actions .btn i { margin-right: 4px; }
    .order-actions form { margin: 0; }
    .risk { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 11px; font-weight: 700; color: #fff; margin-top: 4px; }
    .risk-low { background: #16a34a; }
    .risk-medium { background: #d97706; }
    .risk-high { background: #dc2626; }
    .hist { font-size: 11px; color: #555; margin-top: 3px; }
    .hist b { color: #111; }
    .courier-box { font-size: 11px; margin-top: 6px; padding: 4px 6px; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 4px; text-align: left; }
    .order-toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 12px; }
    .order-toolbar form { margin: 0; }
    .blocked-tag { display:inline-block; background:#111; color:#fff; font-size:10px; padding:1px 6px; border-radius:3px; margin-top:3px; }
</style>
@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-3">
            <h4 class="box-title">{{$order_status}} Order</h4>
        </div>
        <div class="col-lg-9 col-sm-9 col-md-9 text-right">
            <form action="{{ route('admin.order_search') }}" method="get">
                <input type="date" name="from" value="{{$from}}">
                To
                <input type="date" name="to" value="{{$to}}">

                <select name="order_status">
                    <option value="">All status</option>
                    @foreach (App\Services\OrderStatus::ALL as $s)
                        <option value="{{ $s }}" @if ($order_status == $s) selected @endif>{{ $s }}</option>
                    @endforeach
                </select>

                <input name="search" type="text" placeholder="Name / phone / order code / tracking" value="{{$search}}" style="width:230px;">

                <button type="submit" title="Search"><i class="fa fa-search"></i></button>
                <button type="submit" formaction="{{ route('admin.order_export') }}" title="Download CSV (Excel)"><i class="fa fa-download"></i> Export</button>
            </form>
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="order-toolbar">
            <form id="bulk_form" action="{{ route('admin.courier.bulk_send') }}" method="POST" onsubmit="return confirm('সিলেক্ট করা অর্ডারগুলো Steadfast-এ পাঠাবেন?')">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-truck"></i> সিলেক্ট করা অর্ডার কুরিয়ারে পাঠান</button>
            </form>
            <form action="{{ route('admin.courier.sync_all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-default btn-sm"><i class="fa fa-refresh"></i> কুরিয়ার স্ট্যাটাস আপডেট</button>
            </form>
            <small class="text-muted">ঝুঁকি: <span class="risk risk-low">নিরাপদ</span> <span class="risk risk-medium">সন্দেহজনক</span> <span class="risk risk-high">ঝুঁকিপূর্ণ</span></small>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th width="3%"><input type="checkbox" id="check_all" title="Select all"></th>
                    <th width="3%">SL.</th>
                    <th class="text-center" width="8%">Date</th>
                    <th class="text-center" width="7%">Order ID</th>
                    <th class="text-center" width="15%">Customer</th>
                    <th class="text-center" width="22%">Product</th>
                    <th class="text-center" width="6%">Total</th>
                    <th class="text-center" width="6%">Advance</th>
                    <th class="text-center" width="5%">Due</th>
                    <th class="text-center" width="10%">Payment</th>
                    <th class="text-center" width="5%">P.Status</th>
                    <th class="text-center" width="5%">O.Status</th>
                    <th class="text-center" width="5%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @php
                        $sl = ($orders->currentPage()-1) * $orders->perPage();
                        $sl++;
                    @endphp
                    @foreach($orders as $order)
                    @php
                        $lines = isset($items[$order->edit_code]) ? $items[$order->edit_code] : collect();
                        $h = isset($histories[$order->phone]) ? $histories[$order->phone] : null;
                        $level = $order->riskLevel();
                    @endphp
                        <tr>
                            <td>
                                @if (!$order->consignment_id && !in_array($order->order_status, App\Order::STOCK_RETURN_STATUSES))
                                    <input type="checkbox" class="order-check" name="order_ids[]" value="{{ $order->id }}" form="bulk_form">
                                @endif
                            </td>
                            <td>{{$sl++}}</td>
                            <td>{{ $order->created_at->format('d-m-Y h:i A') }}</td>

                            <td>
                                {{ $order->order_code }}
                                @if ($order->source == 'landing')
                                    <br><small class="label label-info">Landing</small>
                                @endif
                            </td>
                            <td>
                                {{ $order->name }} <br>
                                {{ $order->phone }} <br>
                                AD: {{ $order->address }}
                                <br>
                                <span class="risk risk-{{ $level }}" title="{{ collect($order->riskFlags())->map(function ($f) { return App\Services\FraudGuard::label($f); })->implode(', ') }}">
                                    Risk {{ $order->risk_score }}
                                </span>
                                @if ($h)
                                    <div class="hist">
                                        মোট <b>{{ $h['total'] }}</b> ·
                                        সফল <b style="color:#16a34a">{{ $h['delivered'] }}</b> ·
                                        বাতিল/ফেরত <b style="color:#dc2626">{{ $h['returned'] }}</b>
                                    </div>
                                @endif
                                @if (in_array($order->phone, $blocked))
                                    <span class="blocked-tag">BLOCKED</span>
                                @endif
                            </td>
                            <td>
                               <table style="width: 100%;">
                                   <tbody>
                                       @foreach($lines as $orderproduct)
                                         <tr>
                                           <td>
                                                 <strong style="font-size: 12px;">{{ $orderproduct->Product ? $orderproduct->Product->title : $orderproduct->title }}</strong><br />
                                                 <small>
                                                    {!! $orderproduct->variant !!}
                                                 </small>
                                           </td>
                                            <td style="font-size: 12px;">
                                               <strong>{{ number_format($orderproduct->quantity) }} x {{ number_format($orderproduct->sell_price) }}</strong>
                                               <div class="w-100 my-1" style="border-bottom: 1px solid black;"></div>
                                               <strong>{{ number_format($orderproduct->sub_total) }}</strong>
                                            </td>
                                         </tr>
                                       @endforeach
                                       <tr>
                                           <td class="text-right">Shipping charge:</td>
                                           <td>{{ number_format($order->shipping_charge) }}</td>
                                       </tr>
                                   </tbody>
                               </table>
                            </td>
                            <td><strong>{{ number_format($order->total) }}</strong></td>
                            <td><strong>{{ number_format($order->advance) }}</strong></td>
                            <td><strong>{{ number_format($order->total-$order->advance) }}</strong></td>
                            <td>
                                A.M: {{ $order->advance_method }}<br>
                                A/C: {{ $order->ac_no }} <br>
                                Ttx: {{ $order->adv_trans_id }}<br>
                                @if ($order->paymentID)
                                    <small>P.ID: {{ $order->paymentID }}</small>
                                @endif
                            </td>
                            <td>
                                {{ $order->payment_method }} <br>
                                {{ $order->status }}
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.order_status_change') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{$order->id}}">
                                    <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                                    <select name="order_status" onchange="this.form.submit()">
                                        @foreach (App\Services\OrderStatus::ALL as $s)
                                            <option value="{{ $s }}" @if ($order->order_status == $s) selected @endif>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                <br>
                                {{ $order->software_sale }}
                                @if ($order->consignment_id)
                                    <div class="courier-box">
                                        <strong>{{ $order->courier }}</strong><br>
                                        CID: {{ $order->consignment_id }}<br>
                                        TR: {{ $order->tracking_code }}<br>
                                        <span class="label label-default">{{ App\Services\Steadfast::label($order->courier_status) }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="order-actions">
                                    <a href="{{ route('admin.order_view',$order->id) }}" class="btn btn-info btn-xs" title="View details"><i class="fa fa-eye"></i> Details</a>
                                    <a href="{{ route('admin.cash_memo',$order->id) }}" target="_blank" class="btn btn-warning btn-xs" title="Invoice"><i class="fa fa-print"></i> Invoice</a>
                                    @if ($order->consignment_id)
                                        <form action="{{ route('admin.courier.sync', $order->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-default btn-xs" title="Courier status"><i class="fa fa-refresh"></i> Track</button>
                                        </form>
                                    @elseif (!in_array($order->order_status, App\Order::STOCK_RETURN_STATUSES))
                                        <form action="{{ route('admin.courier.send', $order->id) }}" method="POST" onsubmit="return confirm('{{ $order->order_code }} Steadfast-এ পাঠাবেন? COD: {{ number_format($order->due()) }}৳')">
                                            @csrf
                                            <button class="btn btn-primary btn-xs" title="Send to Steadfast"><i class="fa fa-truck"></i> Courier</button>
                                        </form>
                                    @endif
                                    @if (staff_can('order_delete'))
                                        <form action="{{ route('admin.order_destroy', $order->id) }}" method="POST" onsubmit="return confirm('{{ $order->order_code }} অর্ডারটি পুরোপুরি মুছে ফেলবেন? এটা ফেরত আনা যাবে না।')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-xs" title="Delete order"><i class="fa fa-trash"></i> Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right">P.Total =</td>
                        <td>{{ number_format($orders->sum('total')) }}</td>
                        <td>{{ number_format($orders->sum('advance')) }}</td>
                        <td colspan="1">{{ number_format($orders->sum('total')-$orders->sum('advance')) }}</td>
                    </tr>

                    <tr>
                        <td colspan="6" class="text-right">G.Total =</td>
                        <td>{{ number_format($g_total) }}</td>
                        <td>{{ number_format($g_advance) }}</td>
                        <td colspan="1">{{ number_format($g_total-$g_advance) }}</td>
                    </tr>
                </tfoot>
            </table>
            {{$orders->onEachSide(2)->links()}}
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    document.getElementById('check_all').addEventListener('change', function () {
        var on = this.checked;
        document.querySelectorAll('.order-check').forEach(function (c) { c.checked = on; });
    });
</script>
@endpush
