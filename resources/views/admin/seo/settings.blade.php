@php
    $robots = file_get_contents(public_path('robots.txt'));
    $schema = json_encode(['@context' => 'https://schema.org', '@type' => 'MedicalBusiness', 'name' => config('site.name'), 'url' => url('/'), 'telephone' => config('site.phone'), 'email' => config('site.email')], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
@endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'SEO Settings'])

@section('content')
    <x-page-head title="Global SEO settings" text="Sitemap, robots.txt, tracking codes, structured data and image SEO." />
    <form class="row g-4" data-demo="Global SEO settings saved." novalidate>
        <div class="col-xl-6">
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><div><h5><i class="fa-solid fa-sitemap me-2 text-primary"></i>XML sitemap</h5><p>Auto-generated from indexable pages</p></div><x-badge status="Active" /></div>
                <div class="panel-body">
                    <div class="d-flex gap-2 align-items-center p-3 rounded-4 mb-3" style="background:#f8faff"><i class="fa-solid fa-link text-primary"></i><a href="{{ route('sitemap') }}" target="_blank" class="mono text-truncate">{{ route('sitemap') }}</a></div>
                    <div class="d-flex gap-2 flex-wrap"><button type="button" class="btn btn-soft" data-toast="Sitemap regenerated with 8 URLs"><i class="fa-solid fa-rotate"></i> Regenerate</button><button type="button" class="btn btn-outline-x" data-toast="Sitemap submitted to Google Search Console"><i class="fa-brands fa-google"></i> Ping Google</button></div>
                </div>
            </div>
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5><i class="fa-solid fa-robot me-2 text-primary"></i>robots.txt</h5><a href="{{ asset('robots.txt') }}" target="_blank" class="btn btn-soft btn-sm">View live</a></div>
                <div class="panel-body"><textarea class="code-box" rows="8" aria-label="robots.txt content">{{ $robots }}</textarea></div>
            </div>
            <div class="panel" data-reveal>
                <div class="panel-head"><h5><i class="fa-solid fa-image me-2 text-primary"></i>Favicon &amp; image alt text</h5></div>
                <div class="panel-body">
                    <label class="upload-box d-flex align-items-center gap-3 text-start mb-3"><img src="{{ asset('images/favicon.svg') }}" width="48" height="48" alt="Current favicon"><span><strong class="text-dark d-block">Website favicon</strong><small>SVG / PNG, 64×64</small></span><input type="file" class="d-none" accept="image/*"><span class="btn btn-soft btn-sm ms-auto">Replace</span></label>
                    @foreach ([['eye-exercises-poster.svg', 'Eye Exercises Demo video thumbnail'], ['doctor-photo.jpg', ''], ['og-default.jpg', '']] as [$img, $alt])
                        <div class="d-flex gap-3 align-items-center py-2 border-bottom">
                            <span class="thumb-mini tone-{{ $alt ? 'blue' : 'amber' }}" style="width:52px"><i class="fa-solid fa-image"></i></span>
                            <div class="flex-grow-1"><small class="mono">{{ $img }}</small><input class="form-control form-control-sm mt-1" value="{{ $alt }}" placeholder="Add alt text…" aria-label="Alt text for {{ $img }}"></div>
                            @unless ($alt)<span class="badge-x warning">Missing</span>@endunless
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5><i class="fa-solid fa-chart-column me-2 text-primary"></i>Analytics &amp; verification</h5></div>
                <div class="panel-body"><div class="row g-3">
                    <div class="col-12"><label class="form-label" for="ga">Google Analytics ID</label><div class="input-icon"><i class="fa-brands fa-google"></i><input id="ga" class="form-control" placeholder="G-XXXXXXXXXX"></div></div>
                    <div class="col-12"><label class="form-label" for="gsc">Google Search Console verification</label><div class="input-icon"><i class="fa-solid fa-circle-check"></i><input id="gsc" class="form-control" placeholder="google-site-verification content value"></div></div>
                    <div class="col-12"><label class="form-label" for="fbp">Facebook Pixel ID <small class="text-muted-x fw-normal">(optional)</small></label><div class="input-icon"><i class="fa-brands fa-meta"></i><input id="fbp" class="form-control" placeholder="123456789012345"></div></div>
                </div></div>
            </div>
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><div><h5><i class="fa-solid fa-code me-2 text-primary"></i>Schema markup (JSON-LD)</h5><p>Rendered on every public page</p></div></div>
                <div class="panel-body"><textarea class="code-box" rows="10" aria-label="Schema markup">{{ $schema }}</textarea></div>
            </div>
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5><i class="fa-solid fa-link me-2 text-primary"></i>URL settings</h5></div>
                <div class="panel-body d-grid gap-3">
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="u1" checked><label class="form-check-label" for="u1">SEO-friendly slugs for videos and pages</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="u2" checked><label class="form-check-label" for="u2">Add canonical tag automatically</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="u3" checked><label class="form-check-label" for="u3">Noindex dashboard, admin and checkout pages</label></div>
                </div>
            </div>
            <button class="btn btn-brand btn-lg w-100" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save settings</button>
        </div>
    </form>
@endsection
