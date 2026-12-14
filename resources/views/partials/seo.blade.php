@php
    $siteName = config('site.name');
    $seo = array_merge([
        'title' => $siteName.' – Online Therapy Exercises & Doctor Support',
        'description' => 'Psychotherapist offers guided therapy exercise videos, doctor support and progress tracking with a simple ₹499 / 30-day subscription.',
        'keywords' => 'psychotherapist, online therapy, eye exercises, mental wellness, doctor support, guided exercises',
        'robots' => 'index, follow',
        'image' => asset('images/eye-exercises-poster.svg'),
    ], $seo ?? []);
    $seo['canonical'] = $seo['canonical'] ?? url()->current();
    $seo['og_title'] = $seo['og_title'] ?? $seo['title'];
    $seo['og_description'] = $seo['og_description'] ?? $seo['description'];
    $seo['twitter_title'] = $seo['twitter_title'] ?? $seo['og_title'];
    $seo['twitter_description'] = $seo['twitter_description'] ?? $seo['og_description'];
@endphp
<title>{{ $seo['title'] }}</title>
<meta name="description" content="{{ $seo['description'] }}">
<meta name="keywords" content="{{ $seo['keywords'] }}">
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<meta name="theme-color" content="#2563eb">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $seo['og_title'] }}">
<meta property="og:description" content="{{ $seo['og_description'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $seo['image'] }}">
<meta property="og:image:alt" content="{{ $seo['og_title'] }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['twitter_title'] }}">
<meta name="twitter:description" content="{{ $seo['twitter_description'] }}">
<meta name="twitter:image" content="{{ $seo['image'] }}">

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'MedicalBusiness',
            'name' => $siteName,
            'url' => url('/'),
            'logo' => asset('images/favicon.svg'),
            'email' => config('site.email'),
            'telephone' => config('site.phone'),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('site.address'), 'addressCountry' => 'IN'],
            'medicalSpecialty' => 'Psychiatric',
        ],
        [
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => url('/'),
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
