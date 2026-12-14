{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $p)
@continue(str_contains($p['robots'], 'noindex'))
    <url>
        <loc>{{ url($p['url']) }}</loc>
        <lastmod>2026-12-01</lastmod>
        <changefreq>{{ $p['key'] === 'home' ? 'weekly' : 'monthly' }}</changefreq>
        <priority>{{ $p['key'] === 'home' ? '1.0' : '0.8' }}</priority>
    </url>
@endforeach
</urlset>
