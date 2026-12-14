@extends('layouts.dashboard', ['title' => 'New Support Request'])

@section('content')
    <x-page-head title="New support request" :back-url="route('customer.support')" back-label="Doctor Support" crumb="New request" />
    <div class="row g-4">
        <div class="col-lg-8" data-reveal>
            <form class="panel" data-demo="Request submitted. The doctor will reply soon." data-redirect="{{ route('customer.support') }}" novalidate>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="cat">Category</label><select id="cat" class="form-select" required><option value="">Select category</option><option>Exercise guidance</option><option>Anxiety</option><option>Sleep</option><option>Stress</option><option>Billing</option><option>Other</option></select></div>
                        <div class="col-md-6"><label class="form-label" for="pri">Priority</label><select id="pri" class="form-select"><option>Normal</option><option>High</option><option>Low</option></select></div>
                        <div class="col-12"><label class="form-label" for="sub">Subject</label><input id="sub" class="form-control" placeholder="Short summary of your concern" maxlength="120" required></div>
                        <div class="col-12"><label class="form-label" for="msg">Describe your concern <span class="char-count" id="msgCount"></span></label><textarea id="msg" class="form-control" rows="7" maxlength="2000" data-chars="msgCount" placeholder="Tell the doctor what you're experiencing, since when, and what you've tried." required></textarea></div>
                        <div class="col-12"><label class="upload-box"><input type="file" class="d-none"><i class="fa-solid fa-cloud-arrow-up d-block"></i><strong class="text-dark">Attach a file</strong> <span class="d-block small">PDF, JPG or PNG up to 5 MB (optional)</span></label></div>
                    </div>
                </div>
                <div class="panel-head border-top border-bottom-0 justify-content-end">
                    <a href="{{ route('customer.support') }}" class="btn btn-outline-x">Cancel</a>
                    <button class="btn btn-brand" type="submit"><i class="fa-solid fa-paper-plane"></i> Submit request</button>
                </div>
            </form>
        </div>
        <div class="col-lg-4" data-reveal data-delay="100">
            <div class="panel p-4">
                <h6><i class="fa-solid fa-lightbulb text-warning me-2"></i>Tips for a faster reply</h6>
                <ul class="check-list small mt-3">
                    <li><i class="fa-solid fa-check"></i> Mention how long you've had the concern.</li>
                    <li><i class="fa-solid fa-check"></i> Tell us which videos you have tried.</li>
                    <li><i class="fa-solid fa-check"></i> Keep one topic per request.</li>
                </ul>
                <div class="alert-x err mt-3"><i class="fa-solid fa-triangle-exclamation"></i><div class="small">In an emergency, call <strong>112</strong> or Tele-MANAS <strong>14416</strong> immediately.</div></div>
            </div>
        </div>
    </div>
@endsection
