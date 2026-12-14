@php $user = \App\Support\DemoData::user(); @endphp
@extends('layouts.dashboard', ['title' => 'My Profile'])

@section('content')
    <x-page-head title="My Profile" text="Manage your personal information and password." />
    <div class="row g-4">
        <div class="col-lg-4" data-reveal>
            <div class="panel text-center p-4">
                <div class="position-relative d-inline-block mx-auto">
                    <span class="avatar avatar-lg tone-blue mx-auto" style="box-shadow:0 20px 40px -16px rgba(37,99,235,.7)">{{ $user['initials'] }}</span>
                    <label class="btn btn-white btn-icon position-absolute rounded-circle" style="right:-10px;bottom:-6px" title="Change photo"><input type="file" accept="image/*" class="d-none"><i class="fa-solid fa-camera"></i></label>
                </div>
                <h4 class="mt-3 mb-1">{{ $user['name'] }}</h4>
                <p class="text-muted-x small mb-3">Member since {{ $user['joined'] }}</p>
                <x-badge status="Active" />
                <ul class="info-list text-start mt-4">
                    <li><span>Email</span><strong>{{ $user['email'] }}</strong></li>
                    <li><span>Mobile</span><strong>{{ $user['mobile'] }}</strong></li>
                    <li><span>Plan</span><strong>30 Days · Active</strong></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-8">
            <form class="panel mb-4" data-reveal data-demo="Profile updated successfully." novalidate>
                <div class="panel-head"><div><h5>Personal information</h5><p>Keep your contact details up to date</p></div></div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="pn">Full name</label><input id="pn" class="form-control" value="{{ $user['name'] }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="pe">Email</label><input id="pe" type="email" class="form-control" value="{{ $user['email'] }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="pm">Mobile number</label><input id="pm" type="tel" class="form-control" value="{{ $user['mobile'] }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="pp">Profile photo</label><input id="pp" type="file" accept="image/*" class="form-control"></div>
                    </div>
                </div>
                <div class="panel-head border-top border-bottom-0 justify-content-end"><button class="btn btn-brand" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save changes</button></div>
            </form>
            <form class="panel" data-reveal data-demo="Password changed successfully." novalidate>
                <div class="panel-head"><div><h5>Change password</h5><p>Use at least 8 characters with letters and numbers</p></div></div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" for="cp">Current password</label><div class="input-icon"><i class="fa-solid fa-lock"></i><input id="cp" type="password" class="form-control" required><button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div></div>
                        <div class="col-md-6"><label class="form-label" for="np">New password</label><div class="input-icon"><i class="fa-solid fa-key"></i><input id="np" type="password" class="form-control" minlength="8" required></div></div>
                        <div class="col-md-6"><label class="form-label" for="cnp">Confirm new password</label><div class="input-icon"><i class="fa-solid fa-key"></i><input id="cnp" type="password" class="form-control" minlength="8" required></div></div>
                    </div>
                </div>
                <div class="panel-head border-top border-bottom-0 justify-content-end"><button class="btn btn-brand" type="submit"><i class="fa-solid fa-shield-halved"></i> Update password</button></div>
            </form>
        </div>
    </div>
@endsection
