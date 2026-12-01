{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('temples.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('campaigns.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    @foreach($temples as $temple)
    <url>
        <loc>{{ route('temples.show', $temple->slug) }}</loc>
        <lastmod>{{ $temple->updated_at->toAtomString() }}</lastmod>
        <priority>0.8</priority>
    </url>
    @endforeach
    @foreach($campaigns as $campaign)
    <url>
        <loc>{{ route('campaigns.show', $campaign->slug) }}</loc>
        <lastmod>{{ $campaign->updated_at->toAtomString() }}</lastmod>
        <priority>0.8</priority>
    </url>
    @endforeach
</urlset>

