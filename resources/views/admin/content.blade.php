@extends('layouts.dashboard', ['area' => 'admin', 'title' => 'Website Content'])

@section('content')
    <x-page-head title="Website content" text="Edit the text, images and links shown on the public website.">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-white"><i class="fa-solid fa-arrow-up-right-from-square"></i> Preview site</a>
    </x-page-head>

    <div class="tabs-x nav mb-4" role="tablist" data-reveal>
        @foreach (['general' => 'General', 'hero' => 'Hero', 'about' => 'About', 'features' => 'Features', 'demo' => 'Demo video', 'pricing' => 'Pricing', 'contact' => 'Contact', 'footer' => 'Footer & social'] as $k => $label)
            <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $k }}" type="button" role="tab">{{ $label }}</button>
        @endforeach
    </div>

    <form class="tab-content" data-demo="Website content saved and published." novalidate data-reveal>
        <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Branding</h5></div><div class="panel-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="sn">Website name</label><input id="sn" class="form-control" value="{{ config('site.name') }}"></div>
                <div class="col-md-6"><label class="form-label" for="tl">Tagline</label><input id="tl" class="form-control" value="{{ config('site.tagline') }}"></div>
                <div class="col-md-6"><label class="form-label">Logo</label><label class="upload-box d-flex align-items-center gap-3 text-start">@include('partials.brand')<span class="ms-auto small">Click to replace<br>SVG / PNG</span><input type="file" class="d-none" accept="image/*"></label></div>
                <div class="col-md-6"><label class="form-label">Favicon</label><label class="upload-box d-flex align-items-center gap-3 text-start"><img src="{{ asset('images/favicon.svg') }}" width="44" height="44" alt="Current favicon"><span class="ms-auto small">Click to replace<br>64×64 SVG / PNG</span><input type="file" class="d-none" accept="image/*"></label></div>
            </div></div></div>
        </div>
        <div class="tab-pane fade" id="tab-hero" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Hero section</h5></div><div class="panel-body"><div class="row g-3">
                <div class="col-12"><label class="form-label" for="hb">Badge text</label><input id="hb" class="form-control" value="Therapist-guided wellness, at home"></div>
                <div class="col-12"><label class="form-label" for="hh">Hero heading</label><input id="hh" class="form-control" value="Feel calmer, focus better & heal at your own pace."></div>
                <div class="col-12"><label class="form-label" for="hd">Hero description</label><textarea id="hd" class="form-control" rows="3">Psychotherapist brings clinically guided exercise videos, a personal wellness dashboard and direct doctor support together — all for one simple 30-day plan.</textarea></div>
                <div class="col-md-6"><label class="form-label" for="hc1">Primary button</label><input id="hc1" class="form-control" value="Subscribe Now"></div>
                <div class="col-md-6"><label class="form-label" for="hc2">Secondary button</label><input id="hc2" class="form-control" value="Watch Demo"></div>
            </div></div></div>
        </div>
        <div class="tab-pane fade" id="tab-about" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>About section</h5></div><div class="panel-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="ad">Psychotherapist name</label><input id="ad" class="form-control" value="{{ config('site.doctor') }}"></div>
                <div class="col-md-6"><label class="form-label">Doctor photo</label><input type="file" class="form-control" accept="image/*"></div>
                <div class="col-12"><label class="form-label" for="ah">Heading</label><input id="ah" class="form-control" value="Professional care, made simple and affordable"></div>
                <div class="col-12"><label class="form-label" for="at">Description</label><textarea id="at" class="form-control" rows="4">Psychotherapist is an online wellness platform led by qualified clinicians. We turn proven therapy techniques into short, easy-to-follow video exercises and pair them with real doctor support.</textarea></div>
            </div></div></div>
        </div>
        <div class="tab-pane fade" id="tab-features" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Feature cards</h5><button type="button" class="btn btn-soft btn-sm" data-toast="New feature card added"><i class="fa-solid fa-plus"></i> Add card</button></div><div class="panel-body d-grid gap-3">
                @foreach (config('site.features') as $f)
                    <div class="d-flex gap-3 align-items-start p-3 rounded-4 border tone-{{ $f['tone'] }}">
                        <span class="icon-soft"><i class="fa-solid {{ $f['icon'] }}"></i></span>
                        <div class="row g-2 flex-grow-1"><div class="col-md-4"><input class="form-control" value="{{ $f['title'] }}" aria-label="Feature title"></div><div class="col-md-8"><input class="form-control" value="{{ $f['text'] }}" aria-label="Feature text"></div></div>
                        <button type="button" class="btn btn-icon btn-danger-soft" data-toast="Feature card removed" aria-label="Remove"><i class="fa-solid fa-trash"></i></button>
                    </div>
                @endforeach
            </div></div>
        </div>
        <div class="tab-pane fade" id="tab-demo" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Demo video section</h5></div><div class="panel-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="dt">Section heading</label><input id="dt" class="form-control" value="Eye Exercises Demo"></div>
                <div class="col-md-6"><label class="form-label" for="dv">Public demo video</label><select id="dv" class="form-select"><option>Eye Exercises Demo (eye-exercises-demo.mp4)</option></select></div>
                <div class="col-12"><label class="form-label" for="dd">Description</label><textarea id="dd" class="form-control" rows="3">Try a real session before you subscribe. This short guided routine relaxes eye muscles and eases screen strain.</textarea></div>
            </div></div></div>
        </div>
        <div class="tab-pane fade" id="tab-pricing" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Pricing section</h5><a href="{{ route('admin.plans') }}" class="btn btn-soft btn-sm">Manage plans</a></div><div class="panel-body"><div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="pr">Displayed price (₹)</label><input id="pr" type="number" class="form-control" value="{{ config('site.plan.price') }}"></div>
                <div class="col-md-4"><label class="form-label" for="pv">Validity (days)</label><input id="pv" type="number" class="form-control" value="{{ config('site.plan.validity') }}"></div>
                <div class="col-md-4"><label class="form-label" for="pb">Badge</label><input id="pb" class="form-control" value="Most popular"></div>
                <div class="col-12"><label class="form-label" for="ph">Section heading</label><input id="ph" class="form-control" value="One simple plan. Everything included."></div>
            </div></div></div>
        </div>
        <div class="tab-pane fade" id="tab-contact" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Contact details</h5></div><div class="panel-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="ce">Email</label><input id="ce" class="form-control" value="{{ config('site.email') }}"></div>
                <div class="col-md-6"><label class="form-label" for="cp">Phone</label><input id="cp" class="form-control" value="{{ config('site.phone') }}"></div>
                <div class="col-md-6"><label class="form-label" for="ch">Working hours</label><input id="ch" class="form-control" value="{{ config('site.hours') }}"></div>
                <div class="col-12"><label class="form-label" for="ca">Address</label><textarea id="ca" class="form-control" rows="2">{{ config('site.address') }}</textarea></div>
            </div></div></div>
        </div>
        <div class="tab-pane fade" id="tab-footer" role="tabpanel">
            <div class="panel"><div class="panel-head"><h5>Footer &amp; social links</h5></div><div class="panel-body"><div class="row g-3">
                <div class="col-12"><label class="form-label" for="fa">Footer about text</label><textarea id="fa" class="form-control" rows="2">{{ config('site.tagline') }}</textarea></div>
                @foreach (config('site.social') as $s)
                    <div class="col-md-6"><label class="form-label">{{ $s['label'] }}</label><div class="input-icon"><i class="fa-brands {{ $s['icon'] }}"></i><input class="form-control" placeholder="https://" value="https://{{ strtolower($s['label']) === 'x' ? 'x' : strtolower($s['label']) }}.com/psychotherapist"></div></div>
                @endforeach
                <div class="col-12"><label class="form-label" for="fc">Copyright text</label><input id="fc" class="form-control" value="© {{ date('Y') }} Psychotherapist. All rights reserved."></div>
            </div></div></div>
        </div>
        <div class="d-flex justify-content-end mt-4"><button class="btn btn-brand btn-lg" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save &amp; publish</button></div>
    </form>
@endsection
