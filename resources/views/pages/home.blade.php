@extends('layouts.public', ['seo' => [
    'title' => 'Psychotherapist – Online Therapy Exercises & Doctor Support',
    'description' => 'Guided therapy exercise videos, doctor support and progress tracking. Watch the free Eye Exercises Demo and subscribe for ₹499 / 30 days.',
]])

@section('content')
    @include('sections.hero')
    @include('sections.features')
    @include('sections.video')
    @include('sections.library', ['bg' => 'bg-soft'])
    @include('sections.about')
    @include('sections.steps')
    @include('sections.pricing')
    @include('sections.faq')
    @include('sections.cta')
@endsection
