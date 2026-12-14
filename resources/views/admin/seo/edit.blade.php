@php $desc = 'Guided therapy exercise videos, doctor support and progress tracking. Watch the free Eye Exercises Demo and subscribe for ₹499 / 30 days.'; @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'SEO · '.$page['page']])

@section('content')
    <x-page-head :title="'SEO · '.$page['page']" :back-url="route('admin.seo')" back-label="SEO Pages" crumb="Edit">
        <a href="{{ url($page['url']) }}" target="_blank" class="btn btn-white"><i class="fa-solid fa-arrow-up-right-from-square"></i> View page</a>
    </x-page-head>
    <form class="row g-4" data-demo="SEO settings saved for {{ $page['page'] }}." novalidate>
        <div class="col-xl-7">
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5><i class="fa-brands fa-google me-2 text-primary"></i>Search engine</h5></div>
                <div class="panel-body"><div class="row g-3">
                    <div class="col-12"><label class="form-label" for="st">SEO title <span class="char-count" id="stc"></span></label><input id="st" class="form-control" maxlength="60" value="{{ $page['title'] }}" data-chars="stc" data-preview="gTitle"></div>
                    <div class="col-12"><label class="form-label" for="md">Meta description <span class="char-count" id="mdc"></span></label><textarea id="md" class="form-control" rows="3" maxlength="160" data-chars="mdc" data-preview="gDesc">{{ $desc }}</textarea></div>
                    <div class="col-12"><label class="form-label" for="mk">Meta keywords</label><input id="mk" class="form-control" value="psychotherapist, online therapy, eye exercises, mental wellness"><div class="form-hint">Comma separated</div></div>
                    <div class="col-md-8"><label class="form-label" for="cu">Canonical URL</label><input id="cu" class="form-control" value="{{ url($page['url']) }}"></div>
                    <div class="col-md-4"><label class="form-label" for="mr">Meta robots</label><select id="mr" class="form-select">@foreach (['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $r)<option {{ $page['robots'] === $r ? 'selected' : '' }}>{{ $r }}</option>@endforeach</select></div>
                </div></div>
            </div>
            <div class="panel mb-4" data-reveal>
                <div class="panel-head"><h5><i class="fa-brands fa-facebook me-2 text-primary"></i>Open Graph</h5></div>
                <div class="panel-body"><div class="row g-3">
                    <div class="col-12"><label class="form-label" for="ogt">OG title</label><input id="ogt" class="form-control" value="{{ $page['title'] }}" data-preview="ogTitle"></div>
                    <div class="col-12"><label class="form-label" for="ogd">OG description</label><textarea id="ogd" class="form-control" rows="2">{{ $desc }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">OG image</label><input type="file" class="form-control" accept="image/*"><div class="form-hint">1200×630 recommended</div></div>
                    <div class="col-md-6"><label class="form-label" for="oga">OG image alt text</label><input id="oga" class="form-control" value="Psychotherapist – Eye Exercises Demo"></div>
                </div></div>
            </div>
            <div class="panel" data-reveal>
                <div class="panel-head"><h5><i class="fa-brands fa-x-twitter me-2"></i>Twitter card</h5></div>
                <div class="panel-body"><div class="row g-3">
                    <div class="col-12"><label class="form-label" for="twt">Twitter title</label><input id="twt" class="form-control" value="{{ $page['title'] }}"></div>
                    <div class="col-12"><label class="form-label" for="twd">Twitter description</label><textarea id="twd" class="form-control" rows="2">{{ $desc }}</textarea></div>
                    <div class="col-12"><label class="form-label">Twitter image</label><input type="file" class="form-control" accept="image/*"></div>
                </div></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div style="position:sticky;top:96px">
                <div class="panel mb-4" data-reveal>
                    <div class="panel-head"><h5>Google preview</h5></div>
                    <div class="panel-body"><div class="seo-preview"><div class="g-url">{{ url($page['url']) }}</div><div class="g-title" id="gTitle">{{ $page['title'] }}</div><div class="g-desc" id="gDesc">{{ $desc }}</div></div></div>
                </div>
                <div class="panel mb-4" data-reveal>
                    <div class="panel-head"><h5>Social preview</h5></div>
                    <div class="panel-body"><div class="og-preview"><div class="og-img"><img src="{{ asset('images/eye-exercises-poster.svg') }}" alt="" style="width:100%;height:100%;object-fit:cover"></div><div class="og-body"><small>{{ parse_url(url('/'), PHP_URL_HOST) }}</small><strong id="ogTitle">{{ $page['title'] }}</strong></div></div></div>
                </div>
                <button class="btn btn-brand btn-lg w-100" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save SEO settings</button>
            </div>
        </div>
    </form>
@endsection
