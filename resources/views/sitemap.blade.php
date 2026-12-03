<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>

        <loc>{{ url('/') }}</loc>

        <lastmod>{{ Carbon\Carbon::now()->tz('UTC')->toAtomString() }}</lastmod>

        <changefreq>monthly</changefreq>

        <priority>0.8</priority>

    </url>

    <url>

        <loc>{{ url('/') }}/contact</loc>

        <lastmod>{{ Carbon\Carbon::now()->tz('UTC')->toAtomString() }}</lastmod>

        <changefreq>monthly</changefreq>

        <priority>0.8</priority>

    </url>

    <url>

        <loc>{{ url('/') }}/brands</loc>

        <lastmod>{{ Carbon\Carbon::now()->tz('UTC')->toAtomString() }}</lastmod>

        <changefreq>monthly</changefreq>

        <priority>0.8</priority>

    </url>

    @foreach ($policys as $policy)

        <url>

            <loc>{{ url('/') }}/policy/{{ $policy->slug }}</loc>

            <lastmod>{{ $policy->updated_at->tz('UTC')->toAtomString() }}</lastmod>

            <changefreq>monthly</changefreq>

            <priority>0.8</priority>

        </url>

    @endforeach

    @foreach ($categorys as $category)

        <url>

            <loc>{{ url('/') }}/category/{{ $category->slug }}</loc>

            <lastmod>{{ $category->updated_at->tz('UTC')->toAtomString() }}</lastmod>

            <changefreq>monthly</changefreq>

            <priority>0.8</priority>

        </url>

    @endforeach

    @foreach ($brands as $brand)

        <url>

            <loc>{{ url('/') }}/brand/{{ $brand->slug }}</loc>

            <lastmod>{{ $brand->updated_at->tz('UTC')->toAtomString() }}</lastmod>

            <changefreq>monthly</changefreq>

            <priority>0.8</priority>

        </url>

    @endforeach

    @foreach ($products as $product)

        <url>

            <loc>{{ url('/') }}/product/{{ $product->slug }}</loc>

            <lastmod>{{ $product->updated_at->tz('UTC')->toAtomString() }}</lastmod>

            <changefreq>monthly</changefreq>

            <priority>0.8</priority>

        </url>

    @endforeach

</urlset>
