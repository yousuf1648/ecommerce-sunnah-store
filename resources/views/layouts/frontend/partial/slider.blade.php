<section class="ff-hero-section">
    <div class="row" style="margin: 0 -6px;">
        <div class="{{ $banners->count() > 0 ? 'col-lg-8' : 'col-lg-12' }} mb-2 mb-lg-0" style="padding: 0 6px;">
            <div class="home-slider">
                @foreach ($sliders as $key => $slider)
                    <div class="slide {{ $key === 0 ? 'active-slide' : '' }}">
                        <a href="{{ $slider->link ?: '#' }}">
                            <img src="{{ Storage::disk('public')->url($slider->image) }}" alt="{{ $slider->title ?? 'Featured Banner' }}" />
                        </a>
                    </div>
                @endforeach

                @if ($sliders->count() > 1)
                    <button type="button" class="ff-slider-btn ff-slider-prev" aria-label="Previous slide">
                        <i class="material-icons">chevron_left</i>
                    </button>
                    <button type="button" class="ff-slider-btn ff-slider-next" aria-label="Next slide">
                        <i class="material-icons">chevron_right</i>
                    </button>
                    <div class="ff-slider-dots">
                        @foreach ($sliders as $key => $slider)
                            <button type="button" class="ff-slider-dot {{ $key === 0 ? 'active' : '' }}" data-slide="{{ $key }}" aria-label="Slide {{ $key + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if ($banners->count() > 0)
            <div class="col-lg-4" style="padding: 0 6px;">
                <div class="ff-hero-banners">
                    @foreach ($banners->take(2) as $banner)
                        <a href="{{ $banner->link ?: '#' }}" class="ff-hero-banner-card">
                            <img src="{{ Storage::disk('public')->url($banner->image) }}" alt="Promotional Offer" />
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
