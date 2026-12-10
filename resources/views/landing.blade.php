<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@php
    $ogImage = $page->hero_image
        ? Storage::disk('public')->url('landing/'.$page->hero_image)
        : Storage::disk('public')->url('product/'.$product->cover_photo);
    $siteName = isset(website()->title) ? website()->title : config('app.name');
@endphp
<title>{{ $page->headline }} - {{ $siteName }}</title>
<meta name="description" content="{{ str_limit($page->subheadline ?: strip_tags($page->description), 150) }}">
<meta property="og:title" content="{{ $page->headline }}">
<meta property="og:image" content="{{ $ogImage }}">
@php $fav = isset(website()->favicon) && website()->favicon ? url(Storage::disk('public')->url('logo/favicon/'.website()->favicon)) : null; @endphp
@if($fav)
<link rel="icon" type="image/png" sizes="192x192" href="{{ $fav }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ $fav }}">
<link rel="shortcut icon" href="{{ $fav }}">
@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--g:#15803d;--gd:#166534;--gl:#22c55e;--mint:#f0fdf4;--mint2:#dcfce7;--bd:#bbf7d0;--dark:#0f2e1c;--cream:#fefaf0;--cream2:#f5e9c8;--red:#dc2626;--ink:#1a2e22;--mut:#5b6b61}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font-family:"Hind Siliguri","Noto Sans Bengali",system-ui,sans-serif;background:var(--mint);color:var(--ink);line-height:1.65;font-size:16px}
svg.i{width:1.15em;height:1.15em;flex:none;vertical-align:-.2em;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.wrap{max-width:680px;margin:0 auto;padding:0 14px}
.banner{background:linear-gradient(90deg,var(--gd),var(--g));color:#fff;text-align:center;padding:9px 12px;font-weight:600;font-size:15px;display:flex;gap:8px;justify-content:center;align-items:center}
.card{background:#fff;border-radius:22px;padding:22px;margin:16px 0;box-shadow:0 8px 28px rgba(21,128,61,.09);border:1px solid var(--bd)}
.hero{padding:0;overflow:hidden;text-align:center}
.hero .media{background:var(--mint2)}
.hero .media img{width:100%;border-radius:0;margin:0}
.video{position:relative;padding-bottom:56.25%;height:0;background:#000}
.video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.hero .txt{padding:20px 20px 24px}
.hero .txt.head{padding:20px 20px 14px}
.hero .txt.head .sub{margin:0}
h1{font-size:28px;line-height:1.35;margin:0 0 8px;font-weight:700;color:var(--gd)}
h2{font-size:22px;margin:0 0 18px;color:var(--gd);text-align:center;font-weight:700}
h2:after{content:"";display:block;width:54px;height:4px;background:linear-gradient(90deg,var(--g),var(--gl));border-radius:4px;margin:8px auto 0}
.sub{color:var(--mut);margin:0 0 16px}
img{max-width:100%;height:auto;border-radius:14px;display:block;margin:0 auto}
.btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;text-align:center;background:linear-gradient(180deg,var(--g),var(--gd));color:#fff;border:0;border-radius:50px;padding:14px 18px;font-size:19px;font-weight:700;text-decoration:none;cursor:pointer;box-shadow:0 8px 20px rgba(21,128,61,.35);font-family:inherit}
.btn:hover{filter:brightness(1.07)}
.btn.o{background:#ffc107;color:#212b36;box-shadow:0 8px 16px rgba(255,193,7,.24)}
.hero .btn{animation:pulse 2s infinite}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.03)}}
.trust{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:16px}
.trust div{background:var(--mint);border:1px solid var(--bd);border-radius:14px;padding:10px 4px;font-size:13px;font-weight:600;color:var(--gd);line-height:1.3}
.trust svg{display:block;margin:0 auto 4px;width:26px;height:26px}
.desc{font-size:17px}
ul.tick{list-style:none;padding:0;margin:0}
ul.tick li{padding:11px 14px 11px 48px;position:relative;background:var(--mint);border:1px solid var(--bd);border-radius:12px;margin-bottom:8px}
ul.tick li:before{content:"";position:absolute;left:14px;top:13px;width:22px;height:22px;border-radius:50%;background:var(--g) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23fff' stroke-width='3.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12.5l4.5 4.5L19 7.5'/%3E%3C/svg%3E") center/14px no-repeat}
.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
/* slider */
.slider{position:relative}
.track{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;-webkit-overflow-scrolling:touch;scroll-behavior:smooth}
.track::-webkit-scrollbar{display:none}
.track .slide{flex:0 0 100%;scroll-snap-align:center}
.track .slide img{width:100%;max-height:520px;object-fit:contain;background:var(--mint);border:1px solid var(--bd)}
.nav{position:absolute;top:50%;transform:translateY(-50%);width:40px;height:40px;border-radius:50%;border:0;background:#fff;color:var(--gd);box-shadow:0 4px 14px rgba(0,0,0,.2);cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2}
.nav.p{left:-6px}.nav.n{right:-6px}
.dots{display:flex;justify-content:center;gap:7px;margin-top:14px}
.dots i{width:8px;height:8px;border-radius:8px;background:var(--bd);transition:.2s;cursor:pointer}
.dots i.on{width:26px;background:var(--g)}
/* order */
#order{border:2px solid var(--g);scroll-margin-top:10px}
.pkg{display:flex;align-items:center;gap:10px;border:2px solid #dfe9e2;border-radius:14px;padding:13px;margin-bottom:14px;cursor:pointer;position:relative;background:#fff;transition:.15s}
.pkg input{accent-color:var(--g);width:20px;height:20px;flex:none;margin:0}
.pkg.on{border-color:var(--g);background:var(--mint)}
.pkg .tt{flex:1;font-weight:600}
.pkg .pr{font-weight:700;color:var(--gd);white-space:nowrap;font-size:18px}
.pkg s{color:#98a39c;font-weight:400;font-size:14px;margin-left:4px}
.badge{position:absolute;top:-11px;right:14px;background:var(--red);color:#fff;font-size:12px;padding:1px 10px;border-radius:10px}
label.f{display:flex;align-items:center;gap:6px;font-weight:600;margin:14px 0 5px;color:var(--gd)}
input.t,textarea.t,select.t{width:100%;padding:12px 13px;border:1.5px solid #cfe0d4;border-radius:12px;font:inherit;background:#fff;color:inherit}
input.t:focus,textarea.t:focus,select.t:focus{outline:0;border-color:var(--g);box-shadow:0 0 0 3px rgba(21,128,61,.15)}
.qty{display:inline-flex;align-items:center;border:1.5px solid #cfe0d4;border-radius:50px;overflow:hidden}
.qty button{width:44px;height:44px;border:0;background:var(--mint2);color:var(--gd);font-size:22px;cursor:pointer}
.qty input{width:56px;text-align:center;padding:8px 0;border:0;font:inherit;font-weight:700;-moz-appearance:textfield}
.sum{width:100%;border-collapse:collapse;margin:18px 0 8px;background:var(--mint);border-radius:12px}
.sum td{padding:9px 12px;border-bottom:1px dashed var(--bd)}.sum td:last-child{text-align:right;font-weight:600}
.sum tr.tot td{font-weight:700;font-size:19px;border:0;color:var(--gd)}
.err{background:#ffebee;color:#b71c1c;padding:10px 12px;border-radius:10px;margin-bottom:10px}
.hp{position:absolute;left:-9999px;opacity:0}
/* related */
.rel h2{font-size:24px}
.rel .grid{gap:14px}
.rel .it{background:var(--cream);border:1.5px solid var(--cream2);border-radius:26px;padding:12px;text-align:center;box-shadow:0 8px 22px rgba(0,0,0,.06);display:flex;flex-direction:column}
.rel .it a.l{text-decoration:none;color:inherit;display:block}
.rel .it img{border-radius:18px;aspect-ratio:1/1;object-fit:cover;width:100%}
.rel .n{font-weight:700;font-size:16px;margin:10px 0 10px;line-height:1.35;color:var(--dark);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.7em}
.rel .p{color:var(--g);font-weight:700;margin-bottom:10px}
.rel .buy{margin-top:auto;display:flex;align-items:center;justify-content:center;gap:7px;background:var(--gd);color:#fff;text-decoration:none;border-radius:50px;padding:10px 8px;font-weight:700;font-size:15px;white-space:nowrap}
.rel .buy svg{flex:none;width:18px;height:18px}
.rel .buy:hover{background:var(--dark)}
/* footer */
footer.ft{background:var(--dark);margin-top:36px;padding:0 14px 96px;position:relative;color:#a7f3d0;text-align:center;font-size:14px}
footer.ft:before{content:"";position:absolute;left:0;right:0;top:-22px;height:22px;background:var(--dark);-webkit-mask:radial-gradient(22px 22px at 50% 100%,#0000 98%,#000) 0 0/44px 100%;mask:radial-gradient(22px 22px at 50% 100%,#0000 98%,#000) 0 0/44px 100%;transform:scaleY(-1)}
.ft-in{padding-top:18px}
.ft-name{color:#fff;font-weight:700;font-size:20px;letter-spacing:.3px}
.ft-line{width:60px;height:3px;border-radius:3px;background:linear-gradient(90deg,var(--g),var(--gl));margin:10px auto 12px}
.ft-copy{opacity:.85;margin-bottom:12px}
.ft-dev{display:inline-block;padding:7px 18px;border-radius:50px;border:1px solid rgba(253,224,71,.5);color:#fff;text-decoration:none;background:rgba(255,255,255,.06)}
.ft-dev b{color:#fde047}
.call{position:fixed;bottom:0;left:0;right:0;background:#fff;padding:8px 12px;box-shadow:0 -3px 14px rgba(0,0,0,.14);display:flex;gap:8px;z-index:9}
.call{animation:slideup .6s ease both}
@keyframes slideup{from{transform:translateY(100%)}to{transform:none}}
.call .btn{flex:1;margin:0;padding:11px;font-size:16px;position:relative;overflow:hidden;animation:ring 2s infinite}
.call .btn.c{background:linear-gradient(180deg,var(--g),var(--gd));animation:none;--rc:21,128,61}
.call .btn{min-width:0;white-space:nowrap}
@media(max-width:480px){.call{gap:6px;padding:8px}.call .btn{font-size:14px;padding:11px 4px;gap:4px}}
.call .btn.o{--rc:255,193,7}
.call .btn.c svg{animation:shake 1.8s infinite;transform-origin:50% 50%}
.call .btn:not(.c) svg{animation:bounce 1.2s infinite}
.call .btn:after{content:"";position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.45),transparent);transform:skewX(-20deg);animation:shine 2.8s infinite}
@keyframes ring{0%{box-shadow:0 0 0 0 rgba(var(--rc),.55)}70%,100%{box-shadow:0 0 0 14px rgba(var(--rc),0)}}
@keyframes shine{0%{left:-60%}60%,100%{left:130%}}
@keyframes shake{0%,60%,100%{transform:rotate(0)}65%{transform:rotate(-18deg)}70%{transform:rotate(16deg)}75%{transform:rotate(-14deg)}80%{transform:rotate(12deg)}85%{transform:rotate(0)}}
@keyframes bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
.wa-float{position:fixed;right:14px;bottom:86px;z-index:10;width:54px;height:54px;border-radius:50%;background:#25D366;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(37,211,102,.45);animation:waring 2.2s infinite;transition:transform .2s}
.wa-float:hover{transform:scale(1.07)}
.wa-float svg{width:30px;height:30px;fill:currentColor}
@keyframes waring{0%{box-shadow:0 6px 18px rgba(37,211,102,.45),0 0 0 0 rgba(37,211,102,.5)}70%,100%{box-shadow:0 6px 18px rgba(37,211,102,.45),0 0 0 14px rgba(37,211,102,0)}}
@media(max-width:480px){.wa-float{right:10px;bottom:76px;width:50px;height:50px}.wa-float svg{width:28px;height:28px}}
@media(prefers-reduced-motion:reduce){.call,.call *,.hero .btn,.wa-float{animation:none!important}}
@media(max-width:420px){.rel .buy{font-size:14px;padding:9px 6px;gap:5px}.rel .buy svg{width:16px;height:16px}.card.rel{padding:16px 8px}.rel h2{font-size:22px;margin-bottom:14px}.rel .grid{gap:8px}.rel .it{padding:8px;border-radius:22px}.rel .it img{border-radius:16px}.rel .n{font-size:17px;margin:8px 0 8px}}
@media(max-width:380px){h1{font-size:24px}.nav{display:none}}
</style>
</head>
<body>
@if($page->banner_text)<div class="banner"><svg class="i" viewBox="0 0 24 24"><path d="M3 11v2a1 1 0 0 0 1 1h3l8 5V5L7 10H4a1 1 0 0 0-1 1z"/><path d="M19 9a4 4 0 0 1 0 6"/></svg><span>{{ $page->banner_text }}</span></div>@endif

<div class="wrap">
    <div class="card hero">
        <div class="txt head">
            <h1>{{ $page->headline }}</h1>
            @if($page->subheadline)<p class="sub">{{ $page->subheadline }}</p>@endif
        </div>
        @if($page->first_media === 'video' && $page->video_id)
            <div class="media"><div class="video"><iframe src="https://www.youtube-nocookie.com/embed/{{ $page->video_id }}" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen title="video"></iframe></div></div>
        @elseif($page->hero_image)
            <div class="media"><img src="{{ Storage::disk('public')->url('landing/'.$page->hero_image) }}" alt="{{ $page->headline }}"></div>
        @elseif($product->cover_photo)
            <div class="media"><img src="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}" alt="{{ $page->headline }}"></div>
        @endif
        <div class="txt">
            <a href="#order" class="btn o"><svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 11.5a1.5 1.5 0 0 0 1.5 1.1h8.6a1.5 1.5 0 0 0 1.5-1.1L21 7H6"/></svg>{{ $page->button_text }}</a>
            <div class="trust">
                <div><svg class="i" viewBox="0 0 24 24"><path d="M1 3h13v13H1zM14 8h4l4 4v4h-8z"/><circle cx="5.5" cy="18.5" r="2"/><circle cx="18.5" cy="18.5" r="2"/></svg>সারা দেশে ডেলিভারি</div>
                <div><svg class="i" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg>ক্যাশ অন ডেলিভারি</div>
                <div><svg class="i" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>১০০% খাঁটি পণ্য</div>
            </div>
        </div>
    </div>

    @if($page->first_media !== 'video' && $page->video_id)
    <div class="card" style="padding:0;overflow:hidden"><div class="video"><iframe src="https://www.youtube-nocookie.com/embed/{{ $page->video_id }}" loading="lazy" allowfullscreen title="video"></iframe></div></div>
    @endif

    @if($page->description)
    <div class="card desc">{!! nl2br(e($page->description)) !!}</div>
    @endif

    @if($gallery->count())
    <div class="card"><div class="grid">
        @foreach($gallery as $g)
            <img loading="lazy" src="{{ Storage::disk('public')->url('landing/'.$g->path) }}" alt="{{ $page->headline }}">
        @endforeach
    </div></div>
    @endif

    @php $benefits = \App\LandingPage::lines($page->benefits); $features = \App\LandingPage::lines($page->features); @endphp
    @if($benefits)
    <div class="card"><h2>উপকারিতা</h2><ul class="tick">@foreach($benefits as $b)<li>{{ $b }}</li>@endforeach</ul></div>
    @endif
    @if($features)
    <div class="card"><h2>কেন আমাদের থেকে কিনবেন?</h2><ul class="tick">@foreach($features as $f)<li>{{ $f }}</li>@endforeach</ul></div>
    @endif

    @if($reviews->count())
    <div class="card"><h2>কাস্টমারদের রিভিউ</h2>
        <div class="slider" id="rv">
            <div class="track">
            @foreach($reviews as $r)
                <div class="slide"><img loading="lazy" src="{{ Storage::disk('public')->url('landing/'.$r->path) }}" alt="customer review"></div>
            @endforeach
            </div>
            @if($reviews->count() > 1)
            <button type="button" class="nav p" aria-label="prev"><svg class="i" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg></button>
            <button type="button" class="nav n" aria-label="next"><svg class="i" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg></button>
            <div class="dots">@foreach($reviews as $r)<i></i>@endforeach</div>
            @endif
        </div>
    </div>
    @endif

    <div class="card" id="order">
        <h2>অর্ডার করুন</h2>
        @if($errors->any())
            <div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
        <form action="{{ route('landing.order', $page->slug) }}" method="POST" id="orderForm">
            @csrf
            <input type="text" name="website_url" class="hp" tabindex="-1" autocomplete="off">
            @php $sel = old('package', optional($packages->first())->product_price_id); @endphp
            @foreach($packages as $pk)
                @php $pr = $pk->price; @endphp
                <label class="pkg {{ $sel == $pr->id ? 'on' : '' }}">
                    @if($pk->badge)<span class="badge">{{ $pk->badge }}</span>@endif
                    <input type="radio" name="package" value="{{ $pr->id }}" data-price="{{ (int) round($pr->sale_price) }}" {{ $sel == $pr->id ? 'checked' : '' }}>
                    <span class="tt">{{ $pk->label ?: $pr->title }}</span>
                    <span class="pr">{{ number_format($pr->sale_price) }}৳ @if($pr->old_price && $pr->old_price > $pr->sale_price)<s>{{ number_format($pr->old_price) }}৳</s>@endif</span>
                </label>
            @endforeach

            <label class="f">পরিমাণ</label>
            <div class="qty">
                <button type="button" id="minus">−</button>
                <input type="number" name="quantity" id="qty" value="{{ old('quantity', 1) }}" min="1" max="20">
                <button type="button" id="plus">+</button>
            </div>

            <label class="f"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>আপনার নাম</label>
            <input class="t" type="text" name="name" value="{{ old('name') }}" required>
            <label class="f"><svg class="i" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>মোবাইল নম্বর</label>
            <input class="t" type="tel" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
            <label class="f"><svg class="i" viewBox="0 0 24 24"><path d="M12 22s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>সম্পূর্ণ ঠিকানা</label>
            <textarea class="t" name="address" rows="3" required>{{ old('address') }}</textarea>

            @php $rates = delivery_rates(); $freeShip = $product->free_delivery || !($rates['inside'] || $rates['beside'] || $rates['outside']); @endphp
            @if($freeShip)
                <input type="hidden" name="shipping" id="shipping" value="inside">
            @else
            <label class="f"><svg class="i" viewBox="0 0 24 24"><path d="M1 3h13v13H1zM14 8h4l4 4v4h-8z"/><circle cx="5.5" cy="18.5" r="2"/><circle cx="18.5" cy="18.5" r="2"/></svg>ডেলিভারি এলাকা</label>
            <select class="t" name="shipping" id="shipping" required>
                <option value="inside" {{ old('shipping','inside')=='inside' ? 'selected' : '' }}>ঢাকার ভিতরে</option>
                @foreach($cities as $city)
                    <option value="beside" {{ old('shipping')=='beside' ? 'selected' : '' }}>{{ $city->name }}</option>
                @endforeach
                <option value="outside" {{ old('shipping')=='outside' ? 'selected' : '' }}>ঢাকার বাইরে</option>
            </select>
            @endif

            <table class="sum">
                <tr><td>সাবটোটাল</td><td id="sSub">0৳</td></tr>
                <tr><td>ডেলিভারি চার্জ</td><td id="sShip">0৳</td></tr>
                <tr class="tot"><td>মোট (ক্যাশ অন ডেলিভারি)</td><td id="sTot">0৳</td></tr>
            </table>
            @if($page->shipping_note)<p class="sub">{{ $page->shipping_note }}</p>@endif
            <button class="btn" type="submit"><svg class="i" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>অর্ডার কনফার্ম করুন</button>
        </form>
    </div>

    @if($related->count())
    <div class="card rel"><h2>আমাদের অন্যান্য পণ্য</h2>
        <div class="grid">
        @foreach($related as $rp)
            @php $rl = $rp->landing_slug ? route('landing.show', $rp->landing_slug) : route('product_details', $rp->slug); @endphp
            <div class="it">
                <a class="l" href="{{ $rl }}">
                    @if($rp->cover_photo)<img loading="lazy" src="{{ Storage::disk('public')->url('product/cropped-'.$rp->cover_photo) }}" alt="{{ $rp->title }}">@endif
                    <div class="n">{{ $rp->title }}</div>
                </a>
                <a class="buy" href="{{ $rl }}"><svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 11.5a1.5 1.5 0 0 0 1.5 1.1h8.6a1.5 1.5 0 0 0 1.5-1.1L21 7H6"/></svg>এখনি কিনুন</a>
            </div>
        @endforeach
        </div>
    </div>
    @endif
</div>

<footer class="ft">
    <div class="ft-in">
        <div class="ft-name">{{ $siteName }}</div>
        <div class="ft-line"></div>
        <div class="ft-copy">Copyright © {{ date('Y') }} {{ $siteName }}. All rights reserved.</div>
        <a class="ft-dev" href="https://websolutionbd24.com" target="_blank" rel="noopener">Developed by <b>WebSolutionBD24</b></a>
    </div>
</footer>

@php $lpWa = whatsapp_number(); @endphp
    @if($lpWa)<a class="wa-float" aria-label="WhatsApp" title="WhatsApp-এ অর্ডার করুন" href="https://wa.me/{{ $lpWa }}?text={{ urlencode('আসসালামু আলাইকুম, আমি "' . $product->title . '" পণ্যটি অর্ডার করতে চাই।') }}" target="_blank" rel="noopener"><svg viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg></a>@endif

<div class="call">
    @php $lpPhone = website()->phone ?? ''; @endphp
    @if($lpPhone)<a class="btn c" href="tel:{{ preg_replace('/[^0-9+]/', '', strip_tags($lpPhone)) }}"><svg class="i" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>কল করুন</a>@endif
    <a class="btn o" href="#order"><svg class="i" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 11.5a1.5 1.5 0 0 0 1.5 1.1h8.6a1.5 1.5 0 0 0 1.5-1.1L21 7H6"/></svg>{{ $page->button_text }}</a>
</div>

<script>
(function(){
  @php $jsRates = $product->free_delivery ? ['inside' => 0, 'beside' => 0, 'outside' => 0] : delivery_rates(); @endphp
  var rates={inside:{{ $jsRates['inside'] }},beside:{{ $jsRates['beside'] }},outside:{{ $jsRates['outside'] }}};
  var perItems={{ (int) (website()->delivery_item_limit ?? 0) }};
  var q=document.getElementById('qty'),sel=document.getElementById('shipping');
  function fmt(n){return n.toLocaleString('en-US')+'৳';}
  function calc(){
    var r=document.querySelector('input[name=package]:checked');
    var qty=Math.max(1,Math.min(20,parseInt(q.value)||1));
    var sub=r?parseInt(r.dataset.price)*qty:0;
    var ship=(rates[sel.value]||0)*(perItems>0?Math.ceil(qty/perItems):1);
    document.getElementById('sSub').textContent=fmt(sub);
    document.getElementById('sShip').textContent=ship>0?fmt(ship):'ফ্রি';
    document.getElementById('sTot').textContent=fmt(sub+ship);
    document.querySelectorAll('.pkg').forEach(function(l){l.classList.toggle('on',l.querySelector('input').checked);});
  }
  sel.addEventListener('change',calc);
  document.querySelectorAll('input[name=package]').forEach(function(r){r.addEventListener('change',calc);});
  q.addEventListener('input',calc);
  document.getElementById('minus').onclick=function(){q.value=Math.max(1,(parseInt(q.value)||1)-1);calc();};
  document.getElementById('plus').onclick=function(){q.value=Math.min(20,(parseInt(q.value)||1)+1);calc();};
  calc();
})();
</script>
<script>
(function(){
  var rv=document.getElementById('rv'); if(!rv) return;
  var tr=rv.querySelector('.track'),sl=tr.children,dots=rv.querySelectorAll('.dots i'),i=0,t;
  function go(n){i=(n+sl.length)%sl.length;tr.scrollTo({left:sl[i].offsetLeft-tr.offsetLeft,behavior:'smooth'});mark();}
  function mark(){dots.forEach(function(d,k){d.classList.toggle('on',k===i);});}
  function auto(){clearInterval(t);if(sl.length>1)t=setInterval(function(){go(i+1);},4000);}
  var p=rv.querySelector('.nav.p'),n=rv.querySelector('.nav.n');
  if(p){p.onclick=function(){go(i-1);auto();};n.onclick=function(){go(i+1);auto();};}
  dots.forEach(function(d,k){d.onclick=function(){go(k);auto();};});
  var raf;tr.addEventListener('scroll',function(){cancelAnimationFrame(raf);raf=requestAnimationFrame(function(){var w=sl[0].offsetWidth+12;i=Math.round(tr.scrollLeft/w);mark();});});
  tr.addEventListener('touchstart',function(){clearInterval(t);},{passive:true});
  tr.addEventListener('touchend',auto,{passive:true});
  mark();auto();
})();
</script>
</body>
</html>
