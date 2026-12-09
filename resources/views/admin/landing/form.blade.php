@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@section('content')
@php
    $v = function ($field, $default = null) use ($page) {
        return old($field, $page ? $page->$field : $default);
    };
@endphp
<div class="bg-title">
    <div class="row">
        <div class="col-lg-8 col-md-8 col-sm-8">
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-4 col-sm-4 col-md-4 text-right">
            @if($page)
                <a class="btn btn-success btn-xs" target="_blank" href="{{ route('landing.show', $page->slug) }}">View Page</a>
            @endif
            <a class="btn btn-primary btn-xs" href="{{ route('admin.product.index') }}">Back</a>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('admin.landing.save', $product->id) }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="mb-4">
    <div class="white-box">
        <h5>Basic</h5>
        <div class="row">
            <div class="form-group col-md-6">
                <label>Page slug (URL: /lp/<b>slug</b>) <i class="text-danger">*</i></label>
                <input type="text" name="slug" class="form-control" value="{{ $v('slug', $product->slug) }}" required>
            </div>
            <div class="form-group col-md-6">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Active" {{ $v('status','Active')=='Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ $v('status')=='Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="form-group col-md-12">
                <label>Top banner text</label>
                <input type="text" name="banner_text" class="form-control" value="{{ $v('banner_text') }}" placeholder="প্রথম ১০০ জনের জন্য ডেলিভারি চার্জ ফ্রি">
            </div>
            <div class="form-group col-md-12">
                <label>Headline <i class="text-danger">*</i></label>
                <input type="text" name="headline" class="form-control" value="{{ $v('headline', $product->title) }}" required>
            </div>
            <div class="form-group col-md-12">
                <label>Sub headline</label>
                <input type="text" name="subheadline" class="form-control" value="{{ $v('subheadline') }}">
            </div>
            <div class="form-group col-md-4">
                <label>Phone (call link)</label>
                <input type="text" name="phone" class="form-control" value="{{ $v('phone') }}">
            </div>
            <div class="form-group col-md-8">
                <label>Order button text</label>
                <input type="text" name="button_text" class="form-control" value="{{ $v('button_text','অর্ডার করতে চাই') }}">
            </div>
            <div class="form-group col-md-12">
                <label>Delivery note</label>
                <input type="text" name="shipping_note" class="form-control" value="{{ $v('shipping_note') }}" placeholder="সারা বাংলাদেশে ক্যাশ অন ডেলিভারি">
            </div>
        </div>
    </div>

    <div class="white-box">
        <h5>Image &amp; Video</h5>
        <div class="row">
            <div class="form-group col-md-6">
                <label>Hero image</label>
                <input type="file" name="hero_image" class="form-control" accept="image/*">
                @if($page && $page->hero_image)
                    <img src="{{ Storage::disk('public')->url('landing/'.$page->hero_image) }}" style="max-height:120px;margin-top:8px">
                @endif
            </div>
            <div class="form-group col-md-6">
                <label>YouTube video URL</label>
                <input type="text" name="video_url" class="form-control" value="{{ $v('video_url') }}" placeholder="https://www.youtube.com/watch?v=...">
            </div>
            <div class="form-group col-md-12">
                <label>পেজের শুরুতে কী দেখাবে?</label>
                <select name="first_media" class="form-control">
                    <option value="image" {{ $v('first_media','image')=='image' ? 'selected' : '' }}>Hero image (ভিডিও থাকলে নিচে আলাদা সেকশনে)</option>
                    <option value="video" {{ $v('first_media')=='video' ? 'selected' : '' }}>Video (ভিডিও URL দিতে হবে)</option>
                </select>
            </div>
            <div class="form-group col-md-12">
                <label>Gallery images (multiple)</label>
                <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
                @if($page)
                <div class="mt-2">
                    @foreach($page->galleryImages as $img)
                        @include('admin.landing._thumb', ['img' => $img])
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="white-box">
        <h5>Content</h5>
        <div class="row">
            <div class="form-group col-md-12">
                <label>Description</label>
                <textarea name="description" rows="4" class="form-control">{{ $v('description') }}</textarea>
            </div>
            <div class="form-group col-md-6">
                <label>Benefits (one per line)</label>
                <textarea name="benefits" rows="6" class="form-control">{{ $v('benefits') }}</textarea>
            </div>
            <div class="form-group col-md-6">
                <label>Why buy / trust points (one per line)</label>
                <textarea name="features" rows="6" class="form-control">{{ $v('features') }}</textarea>
            </div>
        </div>
    </div>

    <div class="white-box">
        <h5>Packages (pricing) <i class="text-danger">*</i></h5>
        <p class="text-muted">এই প্রোডাক্টের প্রাইস অপশন থেকে যেগুলো পেজে দেখাতে চান সেগুলো সিলেক্ট করুন।</p>
        @if($prices->isEmpty())
            <div class="alert alert-warning">এই প্রোডাক্টে এখনো কোনো pricing নেই। আগে <a href="{{ route('admin.product_pricing', $product->id) }}">pricing</a> সেট করুন।</div>
        @endif
        <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th width="5%">Use</th><th>Price option</th><th>Sale / Old</th><th>Label (optional)</th><th>Badge</th><th width="8%">Order</th></tr></thead>
            <tbody>
            @foreach($prices as $pr)
                @php $sel = isset($selectedPackages[$pr->id]) ? $selectedPackages[$pr->id] : null; @endphp
                <tr>
                    <td><input type="checkbox" name="packages[{{ $pr->id }}][use]" value="1" {{ (old('packages') ? isset(old('packages')[$pr->id]) : $sel) ? 'checked' : '' }}></td>
                    <td>{{ $pr->title }}</td>
                    <td>{{ number_format($pr->sale_price) }}৳ @if($pr->old_price)<s class="text-muted">{{ number_format($pr->old_price) }}৳</s>@endif</td>
                    <td><input type="text" class="form-control" name="packages[{{ $pr->id }}][label]" value="{{ old('packages.'.$pr->id.'.label', $sel ? $sel->label : '') }}"></td>
                    <td><input type="text" class="form-control" name="packages[{{ $pr->id }}][badge]" value="{{ old('packages.'.$pr->id.'.badge', $sel ? $sel->badge : '') }}" placeholder="Best value"></td>
                    <td><input type="number" class="form-control" name="packages[{{ $pr->id }}][serial]" value="{{ old('packages.'.$pr->id.'.serial', $sel ? $sel->serial : 0) }}"></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>

    <div class="white-box">
        <h5>Customer review screenshots</h5>
        <input type="file" name="review_images[]" class="form-control" accept="image/*" multiple>
        @if($page)
        <div class="mt-2">
            @foreach($page->reviewImages as $img)
                @include('admin.landing._thumb', ['img' => $img])
            @endforeach
        </div>
        @endif
    </div>

    <div class="white-box">
        <h5>Related products</h5>
        <label><input type="checkbox" name="show_related" value="1" {{ $v('show_related',1) ? 'checked' : '' }}> Show "other products" section</label>
        <input type="text" id="relFilter" class="form-control mb-2" placeholder="Search product...">
        <div style="max-height:280px;overflow:auto;border:1px solid #ddd;padding:8px" id="relList">
            @foreach($products as $p)
                <label class="d-block rel-item" style="display:block;margin:0">
                    <input type="checkbox" name="related[]" value="{{ $p->id }}" {{ in_array($p->id, (array) old('related', $selectedRelated)) ? 'checked' : '' }}>
                    {{ $p->title }}
                </label>
            @endforeach
        </div>
    </div>

    <button class="btn btn-primary" type="submit">Save Landing Page</button>
</div>
</form>
@if($page)
    @foreach($page->images as $img)
        <form id="del-img-{{ $img->id }}" action="{{ route('admin.landing.image_destroy', $img->id) }}" method="POST" style="display:none">@csrf @method('DELETE')</form>
    @endforeach
@endif
@endsection

@push('js')
<script>
document.getElementById('relFilter').addEventListener('input', function () {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#relList .rel-item').forEach(function (el) {
        el.style.display = el.textContent.toLowerCase().indexOf(q) > -1 ? 'block' : 'none';
    });
});
</script>
@endpush
