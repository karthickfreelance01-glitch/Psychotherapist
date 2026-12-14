@php $plan = config('site.plan'); $editing = $editing ?? false; @endphp
@extends('layouts.dashboard', ['area' => 'admin', 'title' => $editing ? 'Edit Plan' : 'Create Plan'])

@section('content')
    <x-page-head :title="$editing ? 'Edit plan' : 'Create plan'" :back-url="route('admin.plans')" back-label="Subscription Plans" crumb="{{ $editing ? 'Edit' : 'Create' }}" />
    <form class="row g-4" data-demo="{{ $editing ? 'Plan updated. Website pricing refreshed.' : 'Plan created successfully.' }}" data-redirect="{{ route('admin.plans') }}" novalidate>
        <div class="col-lg-8" data-reveal>
            <div class="panel">
                <div class="panel-head"><h5>Plan details</h5></div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" for="pn">Plan name</label><input id="pn" class="form-control" value="{{ $editing ? $plan['name'] : '' }}" placeholder="e.g. Psychotherapist – 30 Days" required></div>
                        <div class="col-md-6"><label class="form-label" for="pp">Price (₹)</label><div class="input-icon"><i class="fa-solid fa-indian-rupee-sign"></i><input id="pp" type="number" min="1" class="form-control" value="{{ $editing ? $plan['price'] : '' }}" required></div></div>
                        <div class="col-md-6"><label class="form-label" for="pv">Validity (days)</label><div class="input-icon"><i class="fa-regular fa-calendar"></i><input id="pv" type="number" min="1" class="form-control" value="{{ $editing ? $plan['validity'] : '' }}" required></div></div>
                        <div class="col-12"><label class="form-label" for="pd">Short description</label><input id="pd" class="form-control" value="{{ $editing ? 'Full access subscription' : '' }}"></div>
                        <div class="col-12"><label class="form-label" for="pf">Features (one per line)</label><textarea id="pf" class="form-control" rows="6">{{ $editing ? implode("\n", $plan['features']) : '' }}</textarea></div>
                        <div class="col-12"><label class="form-label" for="pc">Button text</label><input id="pc" class="form-control" value="Subscribe Now"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-reveal data-delay="100">
            <div class="panel mb-4">
                <div class="panel-head"><h5>Publishing</h5></div>
                <div class="panel-body d-grid gap-3">
                    <div><label class="form-label" for="ps">Status</label><select id="ps" class="form-select"><option>Active</option><option>Draft</option><option>Archived</option></select></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="pw" checked><label class="form-check-label" for="pw">Show on website pricing</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="pf2" checked><label class="form-check-label" for="pf2">Mark as "Most popular"</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="pr" checked><label class="form-check-label" for="pr">Allow renewals</label></div>
                </div>
            </div>
            <div class="alert-x info mb-3"><i class="fa-solid fa-circle-info"></i><div class="small">Price changes apply to new purchases and renewals only. Existing active subscriptions are not affected.</div></div>
            <button class="btn btn-brand btn-lg w-100" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $editing ? 'Update plan' : 'Create plan' }}</button>
        </div>
    </form>
@endsection
