@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Payment Settings'])

@section('content')
    <x-page-head title="Payment settings" text="Razorpay configuration. Keys are read from the server .env file." />
    <div class="row g-4">
        <div class="col-xl-7" data-reveal>
            <form class="panel" data-demo="Payment settings saved." novalidate>
                <div class="panel-head"><div><h5>Razorpay</h5><p>Secure payment gateway for subscriptions</p></div><span class="badge-x success">Connected</span></div>
                <div class="panel-body"><div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Mode</label>
                        <div class="tabs-x nav"><button type="button" class="nav-link active"><i class="fa-solid fa-flask me-1"></i> Test / Sandbox</button><button type="button" class="nav-link"><i class="fa-solid fa-bolt me-1"></i> Live</button></div>
                    </div>
                    <div class="col-md-6"><label class="form-label" for="kid">Key ID</label><input id="kid" class="form-control mono" value="rzp_test_••••••••3kLm" readonly><div class="form-hint">RAZORPAY_KEY_ID in .env</div></div>
                    <div class="col-md-6"><label class="form-label" for="ksec">Key secret</label><input id="ksec" class="form-control" type="password" value="hidden-secret" readonly><div class="form-hint">RAZORPAY_KEY_SECRET in .env</div></div>
                    <div class="col-12"><label class="form-label" for="wurl">Webhook URL</label><div class="input-group"><input id="wurl" class="form-control mono" value="{{ url('/razorpay/webhook') }}" readonly><button type="button" class="btn btn-soft" data-toast="Webhook URL copied"><i class="fa-regular fa-copy"></i></button></div></div>
                    <div class="col-md-6"><label class="form-label" for="wsec">Webhook secret</label><input id="wsec" class="form-control" type="password" value="hidden-secret" readonly><div class="form-hint">RAZORPAY_WEBHOOK_SECRET in .env</div></div>
                    <div class="col-md-6"><label class="form-label" for="cur">Currency</label><select id="cur" class="form-select"><option>INR (₹)</option></select></div>
                    <div class="col-12"><label class="form-label">Webhook events</label><div class="d-flex flex-wrap gap-2">@foreach (['payment.authorized', 'payment.captured', 'payment.failed', 'order.paid'] as $ev)<span class="badge-x primary plain mono" style="background:var(--brand-50)">{{ $ev }}</span>@endforeach</div></div>
                </div></div>
                <div class="panel-head border-top border-bottom-0 justify-content-end"><button type="button" class="btn btn-outline-x" data-toast="Test order created successfully"><i class="fa-solid fa-plug"></i> Test connection</button><button class="btn btn-brand" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button></div>
            </form>
        </div>
        <div class="col-xl-5" data-reveal data-delay="100">
            <div class="panel p-4">
                <h6 class="mb-3"><i class="fa-solid fa-shield-halved text-primary me-2"></i>Payment security checklist</h6>
                <ul class="check-list small">
                    <li><i class="fa-solid fa-check"></i> Orders are created on the Laravel backend, never in the browser</li>
                    <li><i class="fa-solid fa-check"></i> Payment signature verified with HMAC SHA256 before activation</li>
                    <li><i class="fa-solid fa-check"></i> Webhook signature verified using the webhook secret</li>
                    <li><i class="fa-solid fa-check"></i> Duplicate events ignored using unique Razorpay payment IDs</li>
                    <li><i class="fa-solid fa-check"></i> Failed, pending and cancelled payments never activate a plan</li>
                    <li><i class="fa-solid fa-check"></i> API keys stored only in the .env file</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
