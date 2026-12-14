@php $videos = \App\Support\DemoData::videos(); @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Videos'])

@section('content')
    <x-page-head title="Video management" text="Upload sessions, set access rules and choose the public demo video.">
        <a href="{{ route('admin.videos.create') }}" class="btn btn-brand"><i class="fa-solid fa-cloud-arrow-up"></i> Upload video</a>
    </x-page-head>

    <div class="panel mb-4 overflow-hidden" data-reveal>
        <div class="row g-0 align-items-center">
            <div class="col-md-3 p-4 text-center" style="background:var(--brand-950)">
                <div class="video-frame is-visible mx-auto" style="transform:none;max-width:170px;border-radius:30px;padding:8px">
                    @include('partials.player', ['id' => 'admin-demo'])
                </div>
            </div>
            <div class="col-md-9 p-4">
                <span class="badge-x success mb-2">Public demo video</span>
                <h4 class="mb-1">Eye Exercises Demo</h4>
                <p class="text-muted-x mb-3">Shown on the landing page and the Demo Video page. Visible to everyone, no subscription required.</p>
                <div class="d-flex flex-wrap gap-3 small text-muted-x mb-3"><span><i class="fa-regular fa-file-video me-1"></i> videos/eye-exercises-demo.mp4 · 1.6 MB</span><span><i class="fa-solid fa-mobile-screen me-1"></i> 478×850 portrait</span><span><i class="fa-regular fa-clock me-1"></i> 0:12</span></div>
                <div class="d-flex gap-2 flex-wrap"><a href="{{ route('admin.videos.edit', 'eye-exercises-demo') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-pen"></i> Edit details</a><a href="{{ route('admin.videos.create') }}" class="btn btn-outline-x btn-sm"><i class="fa-solid fa-arrow-right-arrow-left"></i> Replace demo</a></div>
            </div>
        </div>
    </div>

    <div class="panel" data-reveal>
        <div class="panel-head">
            <div class="filters flex-grow-1">
                <div class="input-icon" style="min-width:260px"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" placeholder="Search videos" data-filter-table="#vidTable" aria-label="Search videos"></div>
                <select class="form-select w-auto" data-filter-status="#vidTable" aria-label="Filter by status"><option value="">All statuses</option><option value="published">Published</option><option value="draft">Draft</option></select>
            </div>
        </div>
        <div class="table-responsive"><table class="table table-x" id="vidTable">
            <thead><tr><th>Video</th><th>Category</th><th>Duration</th><th>Access</th><th>Views</th><th>Visible</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach ($videos as $v)
                    <tr data-status="{{ $v['status'] }}">
                        <td><div class="cell-user tone-{{ $v['tone'] }}">@include('partials.video-thumb', ['video' => $v])<div><strong>{{ $v['title'] }}</strong><small>/{{ $v['slug'] }}</small></div></div></td>
                        <td>{{ $v['category'] }}</td>
                        <td>{{ $v['duration'] }}</td>
                        <td><x-badge :status="$v['access']" /></td>
                        <td>{{ number_format($v['views']) }}</td>
                        <td><div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" {{ $v['status'] === 'Published' ? 'checked' : '' }} aria-label="Toggle visibility" onchange="showToast(this.checked ? 'Video is now visible' : 'Video hidden')"></div></td>
                        <td><x-badge :status="$v['status']" /></td>
                        <td class="text-end"><div class="table-actions"><a href="{{ route('admin.videos.edit', $v['slug']) }}" aria-label="Edit"><i class="fa-solid fa-pen"></i></a><button class="del" data-toast="Video moved to trash" aria-label="Delete"><i class="fa-solid fa-trash"></i></button></div></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
@endsection
