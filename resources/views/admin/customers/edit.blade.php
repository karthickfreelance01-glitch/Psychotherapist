@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Edit '.$customer['name']])

@section('content')
    <x-page-head title="Edit customer" :back-url="route('admin.customers')" back-label="Customers" crumb="Edit" />
    <form class="panel" style="max-width:900px" data-reveal data-demo="Customer details updated." data-redirect="{{ route('admin.customers.show', $customer['id']) }}" novalidate>
        <div class="panel-body">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="n">Full name</label><input id="n" class="form-control" value="{{ $customer['name'] }}" required></div>
                <div class="col-md-6"><label class="form-label" for="e">Email</label><input id="e" type="email" class="form-control" value="{{ $customer['email'] }}" required></div>
                <div class="col-md-6"><label class="form-label" for="m">Mobile</label><input id="m" class="form-control" value="{{ $customer['mobile'] }}" required></div>
                <div class="col-md-6"><label class="form-label" for="s">Account status</label><select id="s" class="form-select"><option {{ $customer['status'] === 'Active' ? 'selected' : '' }}>Active</option><option {{ $customer['status'] === 'Inactive' ? 'selected' : '' }}>Inactive</option></select></div>
                <div class="col-md-6"><label class="form-label" for="x">Subscription expiry</label><input id="x" type="date" class="form-control" value="2026-12-31"></div>
                <div class="col-md-6"><label class="form-label" for="r">Reset password</label><input id="r" type="password" class="form-control" placeholder="Leave blank to keep current"></div>
                <div class="col-12"><label class="form-label" for="note">Internal note</label><textarea id="note" class="form-control" rows="3" placeholder="Visible to admins only"></textarea></div>
            </div>
        </div>
        <div class="panel-head border-top border-bottom-0 justify-content-end"><a href="{{ route('admin.customers.show', $customer['id']) }}" class="btn btn-outline-x">Cancel</a><button class="btn btn-brand" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save changes</button></div>
    </form>
@endsection
