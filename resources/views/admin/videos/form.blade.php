@php $video = $video ?? null; @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => $video ? 'Edit Video' : 'Upload Video'])

@section('content')
    <x-page-head :title="$video ? 'Edit video' : 'Upload video'" :back-url="route('admin.videos')" back-label="Videos" crumb="{{ $video ? 'Edit' : 'Upload' }}" />
    <form class="row g-4" data-demo="{{ $video ? 'Video details updated.' : 'Video uploaded successfully.' }}" data-redirect="{{ route('admin.videos') }}" novalidate>
        <div class="col-lg-8" data-reveal>
            @if ($video)
                <div class="panel mb-4 p-4 d-flex flex-column flex-md-row gap-4 align-items-center" style="background:var(--brand-950)">
                    <div class="video-frame is-visible" style="transform:none;width:170px;border-radius:30px;padding:8px">@include('partials.player', ['video' => $video, 'id' => 'edit-'.$video['slug']])</div>
                    <div class="text-white"><span class="badge-x success mb-2">Current video</span><h5 class="text-white mb-1">{{ $video['title'] }}</h5><p class="mb-0 small" style="color:#94a3b8">{{ $video['src'] }} · {{ $video['duration'] }} · portrait 478×850</p></div>
                </div>
            @endif
            <div class="panel mb-4">
                <div class="panel-head"><h5>Video details</h5></div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" for="vt">Title</label><input id="vt" class="form-control" value="{{ $video['title'] ?? '' }}" placeholder="e.g. Box Breathing for Calm" required></div>
                        <div class="col-md-6"><label class="form-label" for="vs">URL slug</label><div class="input-group"><span class="input-group-text" style="border-radius:12px 0 0 12px">/videos/</span><input id="vs" class="form-control" value="{{ $video['slug'] ?? '' }}"></div></div>
                        <div class="col-md-6"><label class="form-label" for="vc">Category</label><select id="vc" class="form-select">@foreach (['Eye Care', 'Breathing', 'Anxiety', 'Relaxation', 'Sleep', 'Focus'] as $c)<option {{ ($video['category'] ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
                        <div class="col-12"><label class="form-label" for="vd">Description</label><textarea id="vd" class="form-control" rows="4">{{ $video['text'] ?? '' }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Video file (MP4)</label><label class="upload-box"><input type="file" accept="video/mp4" class="d-none"><i class="fa-solid fa-file-video d-block"></i><strong class="text-dark">{{ $video ? $video['slug'].'.mp4' : 'Choose video' }}</strong><span class="d-block small">MP4 up to 500 MB</span></label></div>
                        <div class="col-md-6"><label class="form-label">Thumbnail / poster</label><label class="upload-box"><input type="file" accept="image/*" class="d-none"><i class="fa-solid fa-image d-block"></i><strong class="text-dark">Choose image</strong><span class="d-block small">JPG, PNG or WebP · 1280×720</span></label></div>
                        <div class="col-12"><label class="form-label" for="va">Thumbnail alt text <small class="text-muted-x fw-normal">(SEO &amp; accessibility)</small></label><input id="va" class="form-control" value="{{ $video ? $video['title'].' – guided session thumbnail' : '' }}"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-reveal data-delay="100">
            <div class="panel mb-4">
                <div class="panel-head"><h5>Access &amp; visibility</h5></div>
                <div class="panel-body d-grid gap-3">
                    <div><label class="form-label" for="vac">Access rule</label><select id="vac" class="form-select"><option {{ ($video['access'] ?? '') === 'Free' ? 'selected' : '' }} value="Free">Free — everyone</option><option {{ ($video['access'] ?? 'Premium') === 'Premium' ? 'selected' : '' }} value="Premium">Premium — active subscribers only</option></select></div>
                    <div><label class="form-label" for="vst">Status</label><select id="vst" class="form-select"><option>Published</option><option {{ ($video['status'] ?? '') === 'Draft' ? 'selected' : '' }}>Draft</option></select></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="vv" checked><label class="form-check-label" for="vv">Visible in customer dashboard</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="vpub" {{ ($video['slug'] ?? '') === 'eye-exercises-demo' ? 'checked' : '' }}><label class="form-check-label" for="vpub">Use as public demo video on website</label></div>
                    <div><label class="form-label" for="vo">Display order</label><input id="vo" type="number" class="form-control" value="1"></div>
                </div>
            </div>
            <button class="btn btn-brand btn-lg w-100" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $video ? 'Save changes' : 'Upload video' }}</button>
        </div>
    </form>
@endsection
