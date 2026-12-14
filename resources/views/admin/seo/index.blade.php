@php $pages = \App\Support\DemoData::seoPages(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'SEO Pages'])

@section('content')
    <x-page-head title="SEO management" text="Control titles, descriptions and social previews for every public page.">
        <a href="{{ route('admin.seo.settings') }}" class="btn btn-white"><i class="fa-solid fa-sitemap"></i> Global SEO settings</a>
    </x-page-head>
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3" data-reveal><x-stat-card label="Indexed pages" value="8 / 9" icon="fa-magnifying-glass" tone="blue" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="60"><x-stat-card label="Avg. SEO score" value="84" icon="fa-gauge-high" tone="green" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="120"><x-stat-card label="Sitemap" value="Live" icon="fa-sitemap" tone="violet" trend="Updated 01 Dec" dir="flat" /></div>
        <div class="col-6 col-xl-3" data-reveal data-delay="180"><x-stat-card label="Missing alt text" value="2" icon="fa-image" tone="amber" trend="Fix in Videos" dir="down" /></div>
    </div>
    <div class="panel" data-reveal>
        <div class="table-responsive"><table class="table table-x">
            <thead><tr><th>Score</th><th>Page</th><th>SEO title</th><th>Robots</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @foreach ($pages as $p)
                    @php $c = $p['score'] >= 85 ? '#10b981' : ($p['score'] >= 75 ? '#f59e0b' : '#ef4444'); @endphp
                    <tr>
                        <td><span class="score" style="--v:{{ $p['score'] }};--c:{{ $c }}"><span>{{ $p['score'] }}</span></span></td>
                        <td><strong class="d-block text-dark">{{ $p['page'] }}</strong><a href="{{ url($p['url']) }}" target="_blank" class="small">{{ $p['url'] }}</a></td>
                        <td style="max-width:380px">{{ $p['title'] }}</td>
                        <td><span class="badge-x {{ str_contains($p['robots'], 'noindex') ? 'warning' : 'success' }}">{{ $p['robots'] }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.seo.edit', $p['key']) }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-pen"></i> Edit SEO</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
@endsection
