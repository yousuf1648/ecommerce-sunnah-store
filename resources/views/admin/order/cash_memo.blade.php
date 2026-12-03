<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <link rel="stylesheet" href="{{ asset('assets/css/invoice.css') }}?v={{ filemtime(public_path('assets/css/invoice.css')) }}">
</head>
<body onload="window.print();">

  <div class="ff-invoice-toolbar">
    <button type="button" class="ff-invoice-print-btn" onclick="window.print();">Print Invoice</button>
  </div>

  <div class="ff-invoice-sheet" id="printableArea">
    <div class="ff-inv-header">
      <div class="ff-inv-brand">
        @if (isset(website()->logo) && website()->logo)
          <img src="{{ Storage::disk('public')->url('logo/'.website()->logo) }}" alt="{{ website()->title ?? config('app.name') }}">
        @endif
        <h2 class="ff-inv-brand-name">{{ website()->title ?? config('app.name') }}</h2>
      </div>

      <div class="ff-inv-meta">
        <span class="ff-inv-badge">Invoice</span>
        <div><strong>Order No:</strong> #{{ $order->order_code }}</div>
        <div><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</div>
        <div><strong>Status:</strong> {{ $order->order_status }}</div>
      </div>
    </div>

    <div class="ff-inv-info-grid">
      <div class="ff-inv-box">
        <h4>Customer Information</h4>
        <p><strong>Name:</strong> {{ $order->name }}</p>
        <p><strong>Phone:</strong> {{ $order->phone }}</p>
        <p><strong>Address:</strong> {{ $order->address }}</p>
      </div>

      <div class="ff-inv-box">
        <h4>Payment Details</h4>
        <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
        <p><strong>Payment Status:</strong> {{ $order->status }}</p>
        @if ($order->advance > 0)
          <p><strong>{{ $order->advance_method }}:</strong> {{ $order->ac_no }}</p>
          <p><strong>Transaction ID:</strong> {{ $order->adv_trans_id }}</p>
        @endif
      </div>
    </div>

    <table class="ff-inv-table">
      <thead>
        <tr>
          <th width="10%">Photo</th>
          <th width="46%">Product Name</th>
          <th width="14%" class="text-right">Price</th>
          <th width="10%" class="text-right">Qty</th>
          <th width="20%" class="text-right">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach(order_products($order->edit_code) as $orderproduct)
          <tr>
            <td>
              <img src="{{ Storage::disk('public')->url('product/cropped-'.$orderproduct->Product->cover_photo) }}" class="ff-inv-thumb" alt="{{ $orderproduct->Product->title }}">
            </td>
            <td>
              <strong>{{ $orderproduct->Product->title }}</strong><br>
              <small style="color:#6b7280;">ID #{{ $orderproduct->Product->product_code }}</small>
              @if ($orderproduct->variant)
                <br><small style="color:#6b7280;">{!! $orderproduct->variant !!}</small>
              @endif
            </td>
            <td class="text-right">৳{{ number_format($orderproduct->sell_price) }}</td>
            <td class="text-right">{{ number_format($orderproduct->quantity) }}</td>
            <td class="text-right"><strong>৳{{ number_format($orderproduct->sub_total) }}</strong></td>
          </tr>
        @endforeach

        <tr>
          <td colspan="4" class="text-right">Subtotal</td>
          <td class="text-right"><strong>৳{{ number_format($order->subtotal) }}</strong></td>
        </tr>
        <tr>
          <td colspan="4" class="text-right">Shipping Charge</td>
          <td class="text-right"><strong>৳{{ number_format($order->shipping_charge) }}</strong></td>
        </tr>

        @if ($order->discount > 0)
          <tr>
            <td colspan="4" class="text-right" style="color:#15803d;">Discount ({{ $order->coupon }})</td>
            <td class="text-right" style="color:#15803d;"><strong>-৳{{ number_format($order->discount) }}</strong></td>
          </tr>
        @endif

        <tr class="ff-inv-total-row">
          <td colspan="4" class="text-right">Grand Total</td>
          <td class="text-right">৳{{ number_format($order->total) }}</td>
        </tr>
        <tr>
          <td colspan="4" class="text-right">Advance Paid</td>
          <td class="text-right">৳{{ number_format($order->advance) }}</td>
        </tr>
        <tr class="ff-inv-due-row">
          <td colspan="4" class="text-right">Due Amount</td>
          <td class="text-right">৳{{ number_format($order->total - $order->advance) }}</td>
        </tr>
      </tbody>
    </table>

    @if ($order->comments)
      <div class="ff-inv-comments">
        <strong>Comments:</strong> {{ $order->comments }}
      </div>
    @endif

    <div class="ff-inv-footer">
      <div>
        <div><strong>Phone:</strong> {!! website()->phone !!}</div>
        <div><strong>Email:</strong> {{ website()->email }}</div>
        <div><strong>Address:</strong> {{ website()->address }}</div>
      </div>

      <div class="ff-inv-sign">
        <div class="ff-inv-sign-line">Authorized Signature</div>
      </div>
    </div>
  </div>

</body>
</html>
