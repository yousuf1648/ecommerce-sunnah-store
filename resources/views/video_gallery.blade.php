@extends('layouts.frontend.app')

@section('title')
    ভিডিও গ্যালারি | @if (isset(website()->title)) {{ website()->title }} @else {{ config('app.name') }} @endif
@stop

@section('content')
<div class="content p-b-30">
    <div class="container">
        <section class="ff-section ff-video-gallery-section">
            <div class="ff-section-header">
                <div>
                    <h1 class="ff-section-title">ভিডিও গ্যালারি</h1>
                    <p class="ff-section-subtitle">Watch our latest product stories &amp; farm-to-table videos</p>
                </div>
                <a href="{{ route('home') }}" class="ff-view-all-link">
                    <i class="material-icons" style="font-size:16px;">arrow_back</i> Back to Home
                </a>
            </div>

            @if ($videos->count() > 0)
                <div class="ff-video-grid">
                    @foreach ($videos as $video)
                        <div class="ff-video-card">
                            <div class="ff-video-embed">
                                <iframe
                                    src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                                    title="{{ $video->title ?: 'Video' }}"
                                    loading="lazy"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            </div>
                            @if ($video->title)
                                <div class="ff-video-title">{{ $video->title }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $videos->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted">No videos available right now.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
