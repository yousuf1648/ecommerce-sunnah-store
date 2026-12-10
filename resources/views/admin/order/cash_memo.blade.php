<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <link rel="stylesheet" href="{{ asset('assets/css/invoice.css') }}?v={{ filemtime(public_path('assets/css/invoice.css')) }}">
</head>
<body>

  <div class="ff-invoice-toolbar">
    @if (!empty($public_view))
      <a href="{{ route('home') }}" class="ff-invoice-print-btn" style="background:#fff;color:#159758;border:1px solid #159758;text-decoration:none;margin-right:auto;"
         onclick="if (history.length > 1) { event.preventDefault(); history.back(); }">&larr; Back</a>
    @else
      {{-- admin opens the invoice in a new tab: close it; if the browser refuses, go back instead --}}
      <a href="{{ route('admin.order_view', $order->id) }}" class="ff-invoice-print-btn" style="background:#fff;color:#159758;border:1px solid #159758;text-decoration:none;margin-right:auto;"
         onclick="event.preventDefault(); var href = this.href; window.close(); setTimeout(function () { if (history.length > 1) { history.back(); } else { location.href = href; } }, 300);">&larr; Back</a>
    @endif
    <button type="button" class="ff-invoice-print-btn" onclick="window.print();">Print / Download PDF</button>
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
          <tr class="ff-inv-item">
            <td class="ff-inv-c-photo">
              @if ($orderproduct->Product)<img src="{{ Storage::disk('public')->url('product/cropped-'.$orderproduct->Product->cover_photo) }}" class="ff-inv-thumb" alt="{{ $orderproduct->title }}">@endif
            </td>
            <td class="ff-inv-c-name">
              <strong>{{ $orderproduct->Product ? $orderproduct->Product->title : $orderproduct->title }}</strong><br>
              @if ($orderproduct->Product)<small style="color:#6b7280;">ID #{{ $orderproduct->Product->product_code }}</small>@endif
              @if ($orderproduct->variant)
                <br><small style="color:#6b7280;">{!! $orderproduct->variant !!}</small>
              @endif
            </td>
            <td class="text-right ff-inv-c-price">৳{{ number_format($orderproduct->sell_price) }}</td>
            <td class="text-right ff-inv-c-qty">{{ number_format($orderproduct->quantity) }}</td>
            <td class="text-right ff-inv-c-total"><strong>৳{{ number_format($orderproduct->sub_total) }}</strong></td>
          </tr>
        @endforeach

        <tr class="ff-inv-sum">
          <td colspan="4" class="text-right">Subtotal</td>
          <td class="text-right"><strong>৳{{ number_format($order->subtotal) }}</strong></td>
        </tr>
        <tr class="ff-inv-sum">
          <td colspan="4" class="text-right">Shipping Charge</td>
          <td class="text-right"><strong>৳{{ number_format($order->shipping_charge) }}</strong></td>
        </tr>

        @if ($order->discount > 0)
          <tr class="ff-inv-sum">
            <td colspan="4" class="text-right" style="color:#15803d;">Discount ({{ $order->coupon }})</td>
            <td class="text-right" style="color:#15803d;"><strong>-৳{{ number_format($order->discount) }}</strong></td>
          </tr>
        @endif

        <tr class="ff-inv-sum ff-inv-total-row">
          <td colspan="4" class="text-right">Grand Total</td>
          <td class="text-right">৳{{ number_format($order->total) }}</td>
        </tr>
        <tr class="ff-inv-sum">
          <td colspan="4" class="text-right">Advance Paid</td>
          <td class="text-right">৳{{ number_format($order->advance) }}</td>
        </tr>
        <tr class="ff-inv-sum ff-inv-due-row">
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
      <div class="ff-inv-thanks">
        <strong>Thank you for shopping with {{ website()->title ?? config('app.name') }}!</strong>
        <span>Questions about this order? We are happy to help.</span>
      </div>

      <div class="ff-inv-contact">
        @if (website()->phone)
          <a href="tel:{{ preg_replace('/[^0-9+]/', '', strip_tags(website()->phone)) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
            <span>{{ strip_tags(website()->phone) }}</span>
          </a>
        @endif
        @if (website()->email)
          <a href="mailto:{{ website()->email }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/></svg>
            <span>{{ website()->email }}</span>
          </a>
        @endif
        @if (website()->address)
          <span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
            <span>{{ website()->address }}</span>
          </span>
        @endif
      </div>

      <p class="ff-inv-system-note">This is a system generated invoice and does not require any signature.</p>
    </div>
  </div>

</body>
</html>
