@extends('layouts.app')

@section('title', 'Application Submitted | DivyaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller-join.css') }}" />
@endpush

@section('content')
@php
    $maskedPan = strlen($seller->pan_number) >= 4
        ? str_repeat('•', strlen($seller->pan_number) - 4) . substr($seller->pan_number, -4)
        : $seller->pan_number;
    $maskedAcc = strlen($seller->bank_account_number) >= 4
        ? str_repeat('•', strlen($seller->bank_account_number) - 4) . substr($seller->bank_account_number, -4)
        : $seller->bank_account_number;
@endphp

<section class="seller-onboarding-page">
    <div class="container">
        <div class="seller-success-card">
            <div class="text-center">
                <div class="seller-success-icon">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-2 rounded-pill mb-3">
                    Status: {{ ucfirst($seller->status) }} Verification
                </span>
                <h1 class="fw-bold fs-2 mb-2">Seller Application Submitted!</h1>
                <p class="text-muted mb-4">
                    Thank you, <strong>{{ $seller->full_name }}</strong>. Your store
                    <strong>{{ $seller->shop_name }}</strong> has been registered for verification.
                </p>
            </div>

            <div class="border rounded-4 p-4 bg-light mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Application Reference ID</small>
                        <strong class="fs-5 text-primary">{{ $seller->application_number }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Submitted On</small>
                        <strong>{{ $seller->submitted_at?->format('d M Y, h:i A') }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Store URL Handle</small>
                        <strong>divyamart.com/store/{{ $seller->shop_slug }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Category &amp; Business Type</small>
                        <strong>{{ $seller->primary_category }} ({{ $seller->business_type }})</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Pickup Location</small>
                        <strong>{{ $seller->city }}, {{ $seller->state }} - {{ $seller->pincode }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">KYC &amp; Payout Account</small>
                        <strong>PAN {{ $maskedPan }} | A/C {{ $maskedAcc }} ({{ $seller->ifsc_code }})</strong>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn-seller-next text-decoration-none">
                    <i class="bi bi-house-door"></i>
                    Back to DivyaMart Home
                </a>
                <a href="{{ route('products') }}" class="btn-seller-prev text-decoration-none">
                    <i class="bi bi-grid"></i>
                    Explore Storefront
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
