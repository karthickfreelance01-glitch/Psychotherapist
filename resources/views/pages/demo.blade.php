@extends('layouts.public', ['seo' => [
    'title' => 'Eye Exercises Demo Video | Psychotherapist',
    'description' => 'Watch the free Eye Exercises Demo: a guided routine to relax tired eyes and reduce screen strain.',
]])

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Free demo',
        'title' => 'Watch the <span class="text-gradient">Eye Exercises Demo</span>',
        'text' => 'Experience a real guided session before you subscribe — no account needed.',
        'crumb' => 'Demo Video',
    ])
    @include('sections.video')

    @include('sections.library')
    @include('sections.cta')
@endsection
