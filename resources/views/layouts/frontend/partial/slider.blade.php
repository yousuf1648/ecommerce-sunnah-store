<div class="row" style="margin: 0 -5px;">
    <div class="col-md-12 col-lg-8" style="padding: 0 5px;margin-bottom: 10px;">
        <div class="home-slider">
            @foreach ($sliders as $key=>$slider)
                <div class="slide">
                    <a href="{{$slider->link}}">
                        <img src="{{ Storage::disk('public')->url($slider->image) }}" alt="Camera & gadget" class="img-responsive w-100" width="982" height="500" />
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @notmobile
    <div class="col-md-12 col-lg-4" style="padding: 0 5px;">
        <a href="{{$banners[0]->link}}">
            <img src="{{ Storage::disk('public')->url($banners[0]->image) }}" alt="{{ Storage::disk('public')->url($banners[0]->image) }}" />
        </a>
    </div>
    @endnotmobile
</div>
