<?php

use App\Support\DemoData;
use Illuminate\Support\Facades\Route;

// Public website
Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/how-it-works', 'pages.how-it-works')->name('how-it-works');
Route::view('/demo-video', 'pages.demo')->name('demo');
Route::view('/subscription-plans', 'pages.plans')->name('plans');
Route::view('/contact', 'pages.contact')->name('contact');
Route::get('/{page}', fn (string $page) => view('pages.legal', compact('page')))
    ->whereIn('page', ['privacy-policy', 'terms-and-conditions', 'refund-policy'])
    ->name('legal');

Route::get('/sitemap.xml', fn () => response()
    ->view('seo.sitemap', ['pages' => DemoData::seoPages()])
    ->header('Content-Type', 'application/xml'))->name('sitemap');

// Authentication screens
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
Route::view('/reset-password', 'auth.reset-password')->name('password.reset');

// Checkout & payment result
Route::view('/checkout', 'checkout.index')->name('checkout');
Route::view('/payment/success', 'checkout.success')->name('payment.success');
Route::view('/payment/failed', 'checkout.failed')->name('payment.failed');

// Customer dashboard
Route::prefix('dashboard')->name('customer.')->group(function () {
    Route::view('/', 'customer.dashboard')->name('dashboard');
    Route::view('/subscription', 'customer.subscription')->name('subscription');
    Route::view('/videos', 'customer.videos')->name('videos');
    Route::get('/videos/{slug}', function (string $slug) {
        $video = collect(DemoData::videos())->firstWhere('slug', $slug) ?? abort(404);

        return view('customer.video-show', compact('video'));
    })->name('videos.show');
    Route::view('/support', 'customer.support')->name('support');
    Route::view('/support/new', 'customer.support-create')->name('support.create');
    Route::get('/support/{id}', fn (string $id) => view('customer.support-show', compact('id')))->name('support.show');
    Route::view('/payments', 'customer.payments')->name('payments');
    Route::get('/payments/{id}/invoice', fn (string $id) => view('customer.invoice', compact('id')))->name('payments.invoice');
    Route::view('/profile', 'customer.profile')->name('profile');
});

// Admin dashboard
Route::view('/admin/login', 'auth.admin-login')->name('admin.login');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::view('/customers', 'admin.customers.index')->name('customers');
    Route::get('/customers/{id}', fn (int $id) => view('admin.customers.show', ['customer' => collect(DemoData::customers())->firstWhere('id', $id) ?? abort(404)]))->name('customers.show');
    Route::get('/customers/{id}/edit', fn (int $id) => view('admin.customers.edit', ['customer' => collect(DemoData::customers())->firstWhere('id', $id) ?? abort(404)]))->name('customers.edit');
    Route::view('/plans', 'admin.plans.index')->name('plans');
    Route::view('/plans/create', 'admin.plans.form')->name('plans.create');
    Route::view('/plans/{id}/edit', 'admin.plans.form', ['editing' => true])->name('plans.edit');
    Route::view('/subscriptions', 'admin.subscriptions')->name('subscriptions');
    Route::view('/videos', 'admin.videos.index')->name('videos');
    Route::view('/videos/create', 'admin.videos.form')->name('videos.create');
    Route::get('/videos/{slug}/edit', fn (string $slug) => view('admin.videos.form', ['video' => collect(DemoData::videos())->firstWhere('slug', $slug) ?? abort(404)]))->name('videos.edit');
    Route::view('/support', 'admin.support.index')->name('support');
    Route::get('/support/{id}', fn (string $id) => view('admin.support.show', ['ticket' => collect(DemoData::tickets())->firstWhere('id', $id) ?? abort(404)]))->name('support.show');
    Route::view('/payments', 'admin.payments.index')->name('payments');
    Route::get('/payments/{id}', fn (string $id) => view('admin.payments.show', ['payment' => collect(DemoData::payments())->firstWhere('id', $id) ?? abort(404)]))->name('payments.show');
    Route::view('/reports', 'admin.reports')->name('reports');
    Route::view('/content', 'admin.content')->name('content');
    Route::view('/seo', 'admin.seo.index')->name('seo');
    Route::get('/seo/{key}/edit', fn (string $key) => view('admin.seo.edit', ['page' => collect(DemoData::seoPages())->firstWhere('key', $key) ?? abort(404)]))->name('seo.edit');
    Route::view('/seo-settings', 'admin.seo.settings')->name('seo.settings');
    Route::view('/settings', 'admin.settings')->name('settings');
});
