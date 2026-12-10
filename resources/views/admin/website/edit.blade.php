@extends('layouts.backend.app')

@section('title','Website Information Edit')

@push('css')
<style>
  .ws-wrap { max-width: 1100px; margin: 24px auto; padding: 0 12px; }
  .ws-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
  .ws-head h1 { font-size: 22px; font-weight: 700; margin: 0; color: #1f2937; }
  .ws-head p { margin: 4px 0 0; color: #6b7280; font-size: 13px; }
  .ws-nav { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 18px; }
  .ws-nav a { padding: 6px 12px; border-radius: 999px; background: #f3f4f6; color: #374151; font-size: 13px; text-decoration: none; }
  .ws-nav a:hover { background: #dcfce7; color: #166534; text-decoration: none; }

  .ws-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 18px; box-shadow: 0 1px 2px rgba(0,0,0,.04); scroll-margin-top: 70px; }
  .ws-card-h { display: flex; align-items: center; gap: 10px; padding: 14px 20px; border-bottom: 1px solid #f1f5f9; }
  .ws-card-h i { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: #dcfce7; color: #15803d; }
  .ws-card-h h2 { font-size: 16px; font-weight: 600; margin: 0; color: #111827; }
  .ws-card-h small { display: block; color: #6b7280; font-size: 12px; font-weight: 400; }
  .ws-card-b { padding: 18px 20px 6px; }

  .ws-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; }
  .ws-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .ws-full { grid-column: 1 / -1; }
  @media (max-width: 768px) { .ws-grid, .ws-grid-3 { grid-template-columns: 1fr; } }

  .ws-field { margin-bottom: 16px; }
  .ws-field label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
  .ws-field .form-control { height: auto; min-height: 40px; border-radius: 8px; border: 1px solid #d1d5db; box-shadow: none; padding: 8px 12px; font-size: 14px; }
  .ws-field textarea.form-control { resize: vertical; }
  .ws-field .form-control:focus { border-color: #16a34a; box-shadow: 0 0 0 3px rgba(22,163,74,.15); }
  .ws-hint { display: block; font-size: 12px; color: #9ca3af; margin-top: 4px; }
  .ws-code { font-family: Menlo, Consolas, monospace; font-size: 12px !important; }

  .ws-input-icon { position: relative; }
  .ws-input-icon > i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; width: 16px; text-align: center; }
  .ws-input-icon .form-control { padding-left: 36px; }

  .ws-pay { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; margin-bottom: 16px; }
  .ws-pay label { display: flex; align-items: center; gap: 8px; }
  .ws-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

  .ws-seg { display: flex; background: #f3f4f6; border-radius: 8px; padding: 3px; gap: 3px; }
  .ws-pay .ws-seg label, .ws-seg label { display: block; flex: 1; margin: 0; cursor: pointer; }
  .ws-seg input { display: none; }
  .ws-seg span { display: block; text-align: center; padding: 6px 0; border-radius: 6px; font-size: 13px; font-weight: 600; color: #6b7280; }
  .ws-seg input:checked + span { background: #fff; color: #15803d; box-shadow: 0 1px 2px rgba(0,0,0,.08); }
  .ws-img { border: 1px dashed #d1d5db; border-radius: 10px; padding: 12px; text-align: center; margin-bottom: 16px; background: #fafafa; }
  .ws-img .ws-preview { height: 90px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; background: #fff; border-radius: 8px; overflow: hidden; }
  .ws-img .ws-preview img { max-height: 90px; max-width: 100%; object-fit: contain; }
  .ws-img .ws-preview span { color: #9ca3af; font-size: 12px; }
  .ws-img label { font-size: 13px; font-weight: 600; color: #374151; display: block; margin-bottom: 8px; }
  .ws-img input[type=file] { font-size: 12px; max-width: 100%; margin: 0 auto; }

  .ws-field .ws-switch, .ws-switch { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600; font-size: 13px; color: #374151; margin: 0; }
  .ws-switch input { display: none; }
  .ws-switch .ws-slider { display: inline-block; flex-shrink: 0; width: 40px; height: 22px; background: #d1d5db; border-radius: 999px; position: relative; transition: .2s; }
  .ws-switch .ws-slider:after { content: ''; position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; border-radius: 50%; background: #fff; transition: .2s; }
  .ws-switch input:checked + .ws-slider { background: #16a34a; }
  .ws-switch input:checked + .ws-slider:after { left: 21px; }

  .ws-save { position: sticky; bottom: 16px; z-index: 5; text-align: right; margin-top: 6px; pointer-events: none; }
  .ws-btn { pointer-events: auto; background: #16a34a; border: 0; color: #fff; padding: 11px 30px; border-radius: 8px; font-weight: 600; font-size: 14px; box-shadow: 0 6px 16px rgba(22,163,74,.35); }
  .ws-btn:hover { background: #15803d; color: #fff; }
</style>
@endpush

@section('content')
@php
  $img = function ($path) {
      return $path ? Storage::disk('public')->url($path) : null;
  };
@endphp
<div class="ws-wrap">
  <div class="ws-head">
    <div>
      <h1>Website Information</h1>
      <p>সাইটের সাধারণ তথ্য, যোগাযোগ, পেমেন্ট নম্বর ও SMS setting এখান থেকে পরিবর্তন করুন।</p>
    </div>
  </div>

  <div class="ws-nav">
    <a href="#ws-general">General</a>
    <a href="#ws-contact">Contact</a>
    <a href="#ws-social">Social Media</a>
    <a href="#ws-payment">Payment</a>
    <a href="#ws-delivery">Delivery</a>
    <a href="#ws-sms">SMS</a>
    <a href="#ws-media">Logo & Images</a>
    <a href="#ws-popup">Popup & Notice</a>
    <a href="#ws-code">Custom Code</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul style="margin:0;padding-left:18px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.website.update',$website->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- General --}}
    <div class="ws-card" id="ws-general">
      <div class="ws-card-h">
        <i class="fa fa-globe"></i>
        <h2>General <small>সাইটের নাম ও SEO</small></h2>
      </div>
      <div class="ws-card-b ws-grid">
        <div class="ws-field">
          <label for="title">Application Title <span class="text-danger">*</span></label>
          <input name="title" type="text" class="form-control" id="title" placeholder="Application Title" value="{{ old('title', $website->title) }}">
        </div>
        <div class="ws-field">
          <label for="b_code">Short code</label>
          <input name="b_code" type="text" class="form-control" id="b_code" placeholder="Short code" value="{{ old('b_code', $website->b_code) }}">
        </div>
        <div class="ws-field ws-full">
          <label for="description">Description</label>
          <textarea name="description" id="description" class="form-control" placeholder="Description" rows="2">{{ old('description', $website->description) }}</textarea>
        </div>
        <div class="ws-field">
          <label for="meta_keyword">Meta Keyword</label>
          <textarea name="meta_keyword" id="meta_keyword" class="form-control" placeholder="keyword1, keyword2" rows="3">{{ old('meta_keyword', $website->meta_keyword) }}</textarea>
        </div>
        <div class="ws-field">
          <label for="meta_tag">Meta Description</label>
          <textarea name="meta_tag" id="meta_tag" class="form-control" placeholder="Meta Description" rows="3">{{ old('meta_tag', $website->meta_tag) }}</textarea>
        </div>
      </div>
    </div>

    {{-- Contact --}}
    <div class="ws-card" id="ws-contact">
      <div class="ws-card-h">
        <i class="fa fa-address-book"></i>
        <h2>Contact <small>ফোন, WhatsApp, ইমেইল ও ঠিকানা</small></h2>
      </div>
      <div class="ws-card-b ws-grid">
        <div class="ws-field">
          <label for="phone">Phone No <span class="text-danger">*</span></label>
          <div class="ws-input-icon">
            <i class="fa fa-phone"></i>
            <input name="phone" type="text" class="form-control" id="phone" placeholder="01XXXXXXXXX" value="{{ old('phone', $website->phone) }}">
          </div>
        </div>
        <div class="ws-field">
          <label for="whatsapp">WhatsApp Number</label>
          <div class="ws-input-icon">
            <i class="fa fa-whatsapp" style="color:#16a34a"></i>
            <input name="whatsapp" type="text" class="form-control" id="whatsapp" placeholder="01XXXXXXXXX" value="{{ old('whatsapp', $website->whatsapp) }}">
          </div>
          <span class="ws-hint">ফাঁকা রাখলে Phone No টাই WhatsApp হিসেবে ব্যবহার হবে।</span>
        </div>
        <div class="ws-field">
          <label for="email">Email Address <span class="text-danger">*</span></label>
          <div class="ws-input-icon">
            <i class="fa fa-envelope"></i>
            <input name="email" type="text" class="form-control" id="email" placeholder="info@example.com" value="{{ old('email', $website->email) }}">
          </div>
        </div>
        <div class="ws-field">
          <label for="address">Address <span class="text-danger">*</span></label>
          <textarea name="address" id="address" class="form-control" placeholder="Address" rows="2">{{ old('address', $website->address) }}</textarea>
        </div>
        <div class="ws-field ws-full">
          <label for="google_map">Google Map (embed code)</label>
          <textarea name="google_map" id="google_map" class="form-control ws-code" placeholder='<iframe src="https://www.google.com/maps/embed?..."></iframe>' rows="3">{{ old('google_map', $website->google_map) }}</textarea>
        </div>
      </div>
    </div>

    {{-- Social media --}}
    <div class="ws-card" id="ws-social">
      <div class="ws-card-h">
        <i class="fa fa-share-alt"></i>
        <h2>Social Media <small>যেটার link দেবেন শুধু সেটার আইকন footer-এ দেখাবে</small></h2>
      </div>
      <div class="ws-card-b ws-grid">
        @php
          $socialFields = [
            'facebook'  => ['Facebook',  '<i class="fa fa-facebook" style="color:#1877f2"></i>', 'https://facebook.com/yourpage'],
            'youtube'   => ['YouTube',   '<i class="fa fa-youtube-play" style="color:#ff0000"></i>', 'https://youtube.com/@yourchannel'],
            'twitter'   => ['X (Twitter)', '<i style="font-style:normal;font-weight:700;color:#111">X</i>', 'https://x.com/yourhandle'],
            'instagram' => ['Instagram', '<i class="fa fa-instagram" style="color:#e1306c"></i>', 'https://instagram.com/yourhandle'],
            'tiktok'    => ['TikTok',    '<i class="fa fa-music" style="color:#111"></i>', 'https://tiktok.com/@yourhandle'],
            'messenger' => ['Messenger', '<i class="fa fa-comment" style="color:#0084ff"></i>', 'https://m.me/yourpage'],
          ];
        @endphp
        @foreach ($socialFields as $field => $meta)
          <div class="ws-field">
            <label for="{{ $field }}">{{ $meta[0] }}</label>
            <div class="ws-input-icon">
              {!! $meta[1] !!}
              <input name="{{ $field }}" type="url" class="form-control" id="{{ $field }}" placeholder="{{ $meta[2] }}" value="{{ old($field, $website->$field) }}">
            </div>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Payment --}}
    <div class="ws-card" id="ws-payment">
      <div class="ws-card-h">
        <i class="fa fa-money"></i>
        <h2>Payment Numbers <small>Checkout পেজে অগ্রিম পেমেন্টের জন্য দেখানো হবে। ফাঁকা রাখলে সেই মাধ্যম দেখাবে না।</small></h2>
      </div>
      <div class="ws-card-b ws-grid ws-grid-3">
        @php
          $payFields = [
            'bkash'  => ['bKash',  '#e2136e', '01XXXXXXXXX'],
            'nagad'  => ['Nagad',  '#f6921e', '01XXXXXXXXX'],
            'rocket' => ['Rocket', '#8c3494', '01XXXXXXXXXX'],
          ];
        @endphp
        @foreach ($payFields as $key => $meta)
          @php $typeVal = old($key.'_type', $website->{$key.'_type'} ?: 'Personal'); @endphp
          <div class="ws-pay">
            <div class="ws-field" style="margin:0 0 10px">
              <label for="{{ $key }}_number"><span class="ws-dot" style="background:{{ $meta[1] }}"></span> {{ $meta[0] }} Number</label>
              <input name="{{ $key }}_number" type="text" class="form-control" id="{{ $key }}_number" placeholder="{{ $meta[2] }}" value="{{ old($key.'_number', $website->{$key.'_number'}) }}">
            </div>
            <div class="ws-seg">
              <label><input type="radio" name="{{ $key }}_type" value="Personal" {{ $typeVal == 'Personal' ? 'checked' : '' }}><span>Personal</span></label>
              <label><input type="radio" name="{{ $key }}_type" value="Merchant" {{ $typeVal == 'Merchant' ? 'checked' : '' }}><span>Merchant</span></label>
            </div>
          </div>
        @endforeach
      </div>
      <div class="ws-card-b" style="padding-top:0">
        <span class="ws-hint" style="margin:0 0 14px">Personal হলে গ্রাহককে <b>Send Money</b> করতে বলা হবে, Merchant হলে <b>Payment</b> করতে বলা হবে।</span>
      </div>
    </div>

    {{-- Delivery --}}
    <div class="ws-card" id="ws-delivery">
      <div class="ws-card-h">
        <i class="fa fa-truck"></i>
        <h2>Delivery Charge <small>Product-এ Free delivery দেওয়া থাকলে সেটা হিসাবের বাইরে থাকে।</small></h2>
      </div>
      <div class="ws-card-b ws-grid ws-grid-3">
        <div class="ws-field">
          <label for="delivery_inside">Inside Dhaka (৳) <span class="text-danger">*</span></label>
          <input name="delivery_inside" type="number" min="0" class="form-control" id="delivery_inside" value="{{ old('delivery_inside', $website->delivery_inside) }}">
        </div>
        <div class="ws-field">
          <label for="delivery_beside">Beside Dhaka (৳) <span class="text-danger">*</span></label>
          <input name="delivery_beside" type="number" min="0" class="form-control" id="delivery_beside" value="{{ old('delivery_beside', $website->delivery_beside) }}">
          <span class="ws-hint">Admin → Sub Dhaka City-তে দেওয়া শহরগুলোর জন্য।</span>
        </div>
        <div class="ws-field">
          <label for="delivery_outside">Outside Dhaka (৳) <span class="text-danger">*</span></label>
          <input name="delivery_outside" type="number" min="0" class="form-control" id="delivery_outside" value="{{ old('delivery_outside', $website->delivery_outside) }}">
        </div>
        <div class="ws-field">
          <label for="delivery_item_limit">প্রতি কত পিসে একবার charge <span class="text-danger">*</span></label>
          <input name="delivery_item_limit" type="number" min="0" class="form-control" id="delivery_item_limit" value="{{ old('delivery_item_limit', $website->delivery_item_limit) }}">
          <span class="ws-hint">যেমন 2 দিলে: ১–২ পিস = ১ বার charge, ৩–৪ পিস = ২ বার। 0 দিলে যত পিসই হোক, অর্ডারে একবার।</span>
        </div>
        <div class="ws-field ws-full" style="margin-top:-4px">
          <span class="ws-hint" id="ws-delivery-example"></span>
        </div>
      </div>
    </div>

    {{-- SMS --}}
    <div class="ws-card" id="ws-sms">
      <div class="ws-card-h">
        <i class="fa fa-commenting"></i>
        <h2>SMS Gateway <small>অর্ডার ও অন্যান্য SMS পাঠানোর জন্য</small></h2>
      </div>
      <div class="ws-card-b ws-grid">
        <div class="ws-field ws-full">
          <label for="server_ip">Server IP</label>
          <div class="input-group">
            <input type="text" class="form-control" id="server_ip" value="{{ $serverIp ?? '' }}" readonly>
            <div class="input-group-append">
              <button type="button" class="btn btn-outline-secondary" onclick="var i=document.getElementById('server_ip');i.select();document.execCommand('copy');this.innerText='Copied';var b=this;setTimeout(function(){b.innerText='Copy'},1500);">Copy</button>
            </div>
          </div>
          <span class="ws-hint">এই IP টি SMS provider-এর প্যানেলে whitelist করুন, নাহলে SMS যাবে না।</span>
        </div>
        <div class="ws-field">
          <label for="sms_api_key">API Key</label>
          <input name="sms_api_key" type="password" class="form-control" id="sms_api_key" autocomplete="new-password"
                 placeholder="{{ $website->sms_api_key ? '•••••••• (saved, leave blank to keep)' : 'SMS API key' }}" value="">
          <span class="ws-hint">নিরাপত্তার জন্য সেভ করা key দেখানো হয় না। পরিবর্তন করতে চাইলে নতুন key লিখুন।</span>
        </div>
        <div class="ws-field">
          <label for="sms_sender_id">Sender ID</label>
          <input name="sms_sender_id" type="text" class="form-control" id="sms_sender_id" placeholder="Sender ID" value="{{ old('sms_sender_id', $website->sms_sender_id) }}">
        </div>
        <div class="ws-field">
          <label for="sms_title">SMS Title</label>
          <input name="sms_title" type="text" class="form-control" id="sms_title" maxlength="100" placeholder="{{ config('app.name') }}" value="{{ old('sms_title', $website->sms_title) }}">
          <span class="ws-hint">গ্রাহকের SMS-এ দোকানের যে নাম দেখাবে। খালি রাখলে .env-এর APP_NAME ব্যবহার হবে।</span>
        </div>
      </div>
    </div>

    {{-- Media --}}
    <div class="ws-card" id="ws-media">
      <div class="ws-card-h">
        <i class="fa fa-image"></i>
        <h2>Logo & Images</h2>
      </div>
      <div class="ws-card-b ws-grid ws-grid-3">
        <div class="ws-img">
          <label for="logo">Logo</label>
          <div class="ws-preview">
            @if ($website->logo)
              <img src="{{ Storage::disk('public')->url('logo/'.$website->logo) }}" alt="Logo">
            @else
              <span>No image</span>
            @endif
          </div>
          <input type="file" name="logo" id="logo" accept="image/*">
        </div>
        <div class="ws-img">
          <label for="favicon">Favicon</label>
          <div class="ws-preview">
            @if ($website->favicon)
              <img src="{{ Storage::disk('public')->url('logo/favicon/'.$website->favicon) }}" alt="Favicon">
            @else
              <span>No image</span>
            @endif
          </div>
          <input type="file" name="favicon" id="favicon" accept="image/*">
        </div>
        <div class="ws-img">
          <label for="buy_now">Buy Now <small class="text-muted">(max height 100px)</small></label>
          <div class="ws-preview">
            @if ($img($website->buy_now))
              <img src="{{ $img($website->buy_now) }}" alt="Buy now">
            @else
              <span>No image</span>
            @endif
          </div>
          <input type="file" name="buy_now" id="buy_now" accept="image/*">
        </div>
      </div>
    </div>

    {{-- Popup & notice --}}
    <div class="ws-card" id="ws-popup">
      <div class="ws-card-h">
        <i class="fa fa-bell"></i>
        <h2>Popup & Notice</h2>
      </div>
      <div class="ws-card-b">
        <div class="ws-grid">
          <div class="ws-img">
            <label for="popup_image">Popup Image (Desktop) <small class="text-muted">(max width 800px)</small></label>
            <div class="ws-preview">
              @if ($img($website->popup_image))
                <img src="{{ $img($website->popup_image) }}" alt="Popup">
              @else
                <span>No image</span>
              @endif
            </div>
            <input type="file" name="popup_image" id="popup_image" accept="image/*">
          </div>
          <div class="ws-img">
            <label for="popup_mobile">Popup Image (Mobile)</label>
            <div class="ws-preview">
              @if ($img($website->popup_mobile))
                <img src="{{ $img($website->popup_mobile) }}" alt="Popup mobile">
              @else
                <span>No image</span>
              @endif
            </div>
            <input type="file" name="popup_mobile" id="popup_mobile" accept="image/*">
          </div>
          <div class="ws-field">
            <label for="popup_link">Popup Link</label>
            <input name="popup_link" type="text" class="form-control" id="popup_link" maxlength="150" placeholder="https://" value="{{ old('popup_link', $website->popup_link) }}">
          </div>
          <div class="ws-field" style="display:flex;align-items:flex-end;">
            <label class="ws-switch">
              <input type="checkbox" name="popup_switch" value="1" @if ($website->popup_switch == 1) checked @endif>
              <span class="ws-slider"></span>
              Popup notification on
            </label>
          </div>
          <div class="ws-field ws-full">
            <label for="twitter_api">Notice</label>
            <textarea name="twitter_api" id="twitter_api" class="form-control" placeholder="Notice" rows="2">{{ old('twitter_api', $website->twitter_api) }}</textarea>
          </div>
        </div>
      </div>
    </div>

    {{-- Custom code --}}
    <div class="ws-card" id="ws-code">
      <div class="ws-card-h">
        <i class="fa fa-code"></i>
        <h2>Custom Code <small>Analytics, Pixel ইত্যাদি</small></h2>
      </div>
      <div class="ws-card-b ws-grid">
        <div class="ws-field">
          <label for="header_extra_code">Header custom code</label>
          <textarea name="header_extra_code" id="header_extra_code" class="form-control ws-code" placeholder="Put extra code on head.." rows="5">{{ old('header_extra_code', $website->header_extra_code) }}</textarea>
        </div>
        <div class="ws-field">
          <label for="body_extra_code">Body custom code</label>
          <textarea name="body_extra_code" id="body_extra_code" class="form-control ws-code" placeholder="Put extra code on body.." rows="5">{{ old('body_extra_code', $website->body_extra_code) }}</textarea>
        </div>
      </div>
    </div>

    <div class="ws-save">
      <button type="submit" class="ws-btn"><i class="fa fa-check"></i> Update</button>
    </div>
  </form>
</div>
@endsection

@push('js')
<script>
  // delivery charge example under the Delivery card
  (function () {
    var ids = ['delivery_inside', 'delivery_item_limit'];
    function show() {
      var rate = parseInt(document.getElementById('delivery_inside').value, 10) || 0;
      var limit = parseInt(document.getElementById('delivery_item_limit').value, 10) || 0;
      var parts = [1, 2, 3, 4, 5].map(function (q) {
        var units = limit > 0 ? Math.ceil(q / limit) : 1;
        return q + ' পিস = ' + (rate * units) + '৳';
      });
      document.getElementById('ws-delivery-example').textContent = 'Inside Dhaka উদাহরণ: ' + parts.join(', ');
    }
    ids.forEach(function (id) { document.getElementById(id).addEventListener('input', show); });
    show();
  })();

  // live preview for newly chosen images
  document.querySelectorAll('.ws-img input[type=file]').forEach(function (input) {
    input.addEventListener('change', function () {
      var file = this.files && this.files[0];
      if (!file) return;
      var box = this.closest('.ws-img').querySelector('.ws-preview');
      var reader = new FileReader();
      reader.onload = function (e) { box.innerHTML = '<img src="' + e.target.result + '" alt="">'; };
      reader.readAsDataURL(file);
    });
  });
</script>
@endpush
