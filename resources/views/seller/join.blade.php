@extends('layouts.app')

@section('title', 'Join as Seller | DivyaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/seller-join.css') }}" />
@endpush

@section('content')
@php
    $initialStep = (int) session('error_step', 1);
    $val = static function (string $field, string $default = '') use ($draft): string {
        return (string) old($field, $draft[$field] ?? $default);
    };
@endphp

<section class="seller-onboarding-page">
    <div class="container">
        <!-- HERO BANNER -->
        <div class="seller-hero">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="seller-hero-badge">
                        <i class="bi bi-shop-window"></i>
                        DIVYAMART SELLER ONBOARDING
                    </span>
                    <h1>Start Selling on <span>DivyaMart</span></h1>
                    <p>
                        Complete your seller application in 4 quick steps — Personal Details,
                        Shop Details, Business Address &amp; KYC, and Bank Payout Setup.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="seller-hero-stats">
                        <div class="seller-stat-pill">
                            <strong>{{ number_format($totalSellersCount) }}</strong>
                            <span>Registered Sellers</span>
                        </div>
                        <div class="seller-stat-pill">
                            <strong>4 Steps</strong>
                            <span>Guided Onboarding</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-info alert-dismissible fade show rounded-3 mb-4" role="alert">
                <i class="bi bi-info-circle me-2"></i>{{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($draft !== [] && !session('error_step'))
            <div class="alert alert-primary d-flex flex-wrap align-items-center justify-content-between gap-2 rounded-3 mb-4" role="alert">
                <div>
                    <i class="bi bi-cloud-check me-2"></i>
                    <strong>Draft restored:</strong> Your saved details from Step {{ $savedStep }} have been loaded. Please re-enter your password in Step 1 to continue.
                </div>
                <form method="POST" action="{{ route('seller.join.reset') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary">Start Fresh</button>
                </form>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Please fix the highlighted errors</strong> before submitting your application.
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <!-- MULTI-STEP WIZARD -->
            <div class="col-lg-8">
                <div class="seller-wizard-card">
                    <!-- STEP PROGRESS BAR & HEADERS -->
                    <div class="seller-stepper-header">
                        <div class="seller-progress-track">
                            <div class="seller-progress-fill" id="sellerProgressFill"></div>
                        </div>

                        <div class="seller-steps-grid" role="tablist" aria-label="Seller registration steps">
                            <button type="button" class="seller-step-tab is-active" data-step-tab="1">
                                <span class="seller-step-num" data-step-badge="1">1</span>
                                <div class="seller-step-meta">
                                    <small>Step 1</small>
                                    <span>Personal Details</span>
                                </div>
                            </button>

                            <button type="button" class="seller-step-tab" data-step-tab="2">
                                <span class="seller-step-num" data-step-badge="2">2</span>
                                <div class="seller-step-meta">
                                    <small>Step 2</small>
                                    <span>Shop Details</span>
                                </div>
                            </button>

                            <button type="button" class="seller-step-tab" data-step-tab="3">
                                <span class="seller-step-num" data-step-badge="3">3</span>
                                <div class="seller-step-meta">
                                    <small>Step 3</small>
                                    <span>Address &amp; KYC</span>
                                </div>
                            </button>

                            <button type="button" class="seller-step-tab" data-step-tab="4">
                                <span class="seller-step-num" data-step-badge="4">4</span>
                                <div class="seller-step-meta">
                                    <small>Step 4</small>
                                    <span>Bank &amp; Review</span>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- FORM -->
                    <div class="seller-wizard-body">
                        <div id="sellerGlobalAlert" class="alert alert-danger d-none rounded-3 mb-4" role="alert"></div>

                        <form
                            id="sellerOnboardingForm"
                            method="POST"
                            action="{{ route('seller.join.store') }}"
                            enctype="multipart/form-data"
                            novalidate
                        >
                            @csrf

                            <!-- STEP 1: PERSONAL DETAILS -->
                            <div class="seller-step-panel {{ $initialStep === 1 ? 'is-active' : '' }}" data-step-panel="1">
                                <div class="seller-panel-title">
                                    <div class="seller-panel-icon"><i class="bi bi-person-vcard"></i></div>
                                    <div>
                                        <h2>Personal &amp; Account Details</h2>
                                        <p>Tell us who will manage this DivyaMart seller account.</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="seller-label" for="full_name">Full Name <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-person seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="full_name"
                                                name="full_name"
                                                class="seller-control @error('full_name') is-invalid @enderror"
                                                value="{{ $val('full_name') }}"
                                                placeholder="Enter your full legal name"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="full_name">@error('full_name'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="email">Business Email Address <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-envelope seller-input-icon"></i>
                                            <input
                                                type="email"
                                                id="email"
                                                name="email"
                                                class="seller-control @error('email') is-invalid @enderror"
                                                value="{{ $val('email') }}"
                                                placeholder="seller@yourshop.com"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="email">@error('email'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="phone">Mobile Number <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-telephone seller-input-icon"></i>
                                            <input
                                                type="tel"
                                                id="phone"
                                                name="phone"
                                                class="seller-control @error('phone') is-invalid @enderror"
                                                value="{{ $val('phone') }}"
                                                placeholder="10-digit mobile number"
                                                maxlength="10"
                                                inputmode="numeric"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="phone">@error('phone'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-12">
                                        <label class="seller-label" for="alternate_phone">Alternate Contact Number</label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-phone seller-input-icon"></i>
                                            <input
                                                type="tel"
                                                id="alternate_phone"
                                                name="alternate_phone"
                                                class="seller-control @error('alternate_phone') is-invalid @enderror"
                                                value="{{ $val('alternate_phone') }}"
                                                placeholder="Optional 10-digit backup number"
                                                maxlength="10"
                                                inputmode="numeric"
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="alternate_phone">@error('alternate_phone'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="seller_password">Account Password <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-lock seller-input-icon"></i>
                                            <input
                                                type="password"
                                                id="seller_password"
                                                name="password"
                                                class="seller-control @error('password') is-invalid @enderror"
                                                placeholder="Minimum 8 characters"
                                                minlength="8"
                                                autocomplete="new-password"
                                                required
                                            />
                                            <button type="button" class="seller-pw-toggle" data-toggle-pw="seller_password" aria-label="Toggle password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="seller-field-error" data-error-for="password">@error('password'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="seller_password_confirmation">Confirm Password <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-shield-lock seller-input-icon"></i>
                                            <input
                                                type="password"
                                                id="seller_password_confirmation"
                                                name="password_confirmation"
                                                class="seller-control"
                                                placeholder="Re-enter password"
                                                minlength="8"
                                                autocomplete="new-password"
                                                required
                                            />
                                            <button type="button" class="seller-pw-toggle" data-toggle-pw="seller_password_confirmation" aria-label="Toggle confirm password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="seller-field-error" data-error-for="password_confirmation"></div>
                                    </div>
                                </div>

                                <div class="seller-wizard-actions justify-content-end">
                                    <button type="button" class="btn-seller-next" data-next-step="1">
                                        Next: Shop Details
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- STEP 2: SHOP DETAILS -->
                            <div class="seller-step-panel {{ $initialStep === 2 ? 'is-active' : '' }}" data-step-panel="2">
                                <div class="seller-panel-title">
                                    <div class="seller-panel-icon"><i class="bi bi-shop"></i></div>
                                    <div>
                                        <h2>Shop &amp; Storefront Details</h2>
                                        <p>Set up your brand identity and primary product category.</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="seller-label" for="shop_name">Shop / Store Name <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-building seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="shop_name"
                                                name="shop_name"
                                                class="seller-control @error('shop_name') is-invalid @enderror"
                                                value="{{ $val('shop_name') }}"
                                                placeholder="e.g. Shree Ganesh Electronics"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="shop_name">@error('shop_name'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="shop_slug">Store URL Handle <span>*</span></label>
                                        <div class="seller-slug-box @error('shop_slug') is-invalid @enderror">
                                            <span class="seller-slug-prefix">divyamart.com/store/</span>
                                            <input
                                                type="text"
                                                id="shop_slug"
                                                name="shop_slug"
                                                value="{{ $val('shop_slug') }}"
                                                placeholder="shree-ganesh-electronics"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="shop_slug">@error('shop_slug'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="business_type">Business Type <span>*</span></label>
                                        <select
                                            id="business_type"
                                            name="business_type"
                                            class="seller-control @error('business_type') is-invalid @enderror"
                                            required
                                        >
                                            <option value="">Select business type</option>
                                            @foreach ($businessTypes as $type)
                                                <option value="{{ $type }}" @selected($val('business_type') === $type)>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                        <div class="seller-field-error" data-error-for="business_type">@error('business_type'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="primary_category">Primary Product Category <span>*</span></label>
                                        <select
                                            id="primary_category"
                                            name="primary_category"
                                            class="seller-control @error('primary_category') is-invalid @enderror"
                                            required
                                        >
                                            <option value="">Select primary category</option>
                                            @foreach ($primaryCategories as $category)
                                                <option value="{{ $category }}" @selected($val('primary_category') === $category)>{{ $category }}</option>
                                            @endforeach
                                        </select>
                                        <div class="seller-field-error" data-error-for="primary_category">@error('primary_category'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-12">
                                        <label class="seller-label" for="shop_logo">Shop Logo (Optional)</label>
                                        <div class="seller-upload-box">
                                            <div class="seller-logo-preview" id="shopLogoPreview">
                                                <i class="bi bi-image"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <input
                                                    type="file"
                                                    id="shop_logo"
                                                    name="shop_logo"
                                                    class="form-control form-control-sm"
                                                    accept="image/png,image/jpeg,image/webp"
                                                />
                                                <div class="seller-field-hint">PNG, JPG or WebP up to 2 MB.</div>
                                            </div>
                                        </div>
                                        <div class="seller-field-error" data-error-for="shop_logo">@error('shop_logo'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="seller-label" for="shop_description">About Your Store</label>
                                            <small class="text-muted" id="shopDescCounter">0 / 500</small>
                                        </div>
                                        <textarea
                                            id="shop_description"
                                            name="shop_description"
                                            rows="3"
                                            maxlength="500"
                                            class="seller-control @error('shop_description') is-invalid @enderror"
                                            placeholder="Briefly describe your products, brands, and experience..."
                                        >{{ $val('shop_description') }}</textarea>
                                        <div class="seller-field-error" data-error-for="shop_description">@error('shop_description'){{ $message }}@enderror</div>
                                    </div>
                                </div>

                                <div class="seller-wizard-actions">
                                    <button type="button" class="btn-seller-prev" data-prev-step="1">
                                        <i class="bi bi-arrow-left"></i>
                                        Previous
                                    </button>
                                    <button type="button" class="btn-seller-next" data-next-step="2">
                                        Next: Address &amp; KYC
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- STEP 3: BUSINESS ADDRESS & KYC -->
                            <div class="seller-step-panel {{ $initialStep === 3 ? 'is-active' : '' }}" data-step-panel="3">
                                <div class="seller-panel-title">
                                    <div class="seller-panel-icon"><i class="bi bi-geo-alt"></i></div>
                                    <div>
                                        <h2>Pickup Address &amp; Tax KYC</h2>
                                        <p>Used for courier pickup, invoicing, and seller verification.</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="seller-label" for="address_line_1">Address Line 1 <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-house-door seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="address_line_1"
                                                name="address_line_1"
                                                class="seller-control @error('address_line_1') is-invalid @enderror"
                                                value="{{ $val('address_line_1') }}"
                                                placeholder="Shop No., Building / Street Name"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="address_line_1">@error('address_line_1'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-12">
                                        <label class="seller-label" for="address_line_2">Address Line 2 / Landmark</label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-signpost-2 seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="address_line_2"
                                                name="address_line_2"
                                                class="seller-control @error('address_line_2') is-invalid @enderror"
                                                value="{{ $val('address_line_2') }}"
                                                placeholder="Area, Market, or Nearby Landmark (optional)"
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="address_line_2">@error('address_line_2'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="seller-label" for="city">City <span>*</span></label>
                                        <input
                                            type="text"
                                            id="city"
                                            name="city"
                                            class="seller-control @error('city') is-invalid @enderror"
                                            value="{{ $val('city') }}"
                                            placeholder="e.g. Surat"
                                            required
                                        />
                                        <div class="seller-field-error" data-error-for="city">@error('city'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="seller-label" for="state">State / UT <span>*</span></label>
                                        <select
                                            id="state"
                                            name="state"
                                            class="seller-control @error('state') is-invalid @enderror"
                                            required
                                        >
                                            <option value="">Select state</option>
                                            @foreach ($indianStates as $state)
                                                <option value="{{ $state }}" @selected($val('state') === $state)>{{ $state }}</option>
                                            @endforeach
                                        </select>
                                        <div class="seller-field-error" data-error-for="state">@error('state'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="seller-label" for="pincode">Pincode <span>*</span></label>
                                        <input
                                            type="text"
                                            id="pincode"
                                            name="pincode"
                                            class="seller-control @error('pincode') is-invalid @enderror"
                                            value="{{ $val('pincode') }}"
                                            placeholder="6-digit pincode"
                                            maxlength="6"
                                            inputmode="numeric"
                                            required
                                        />
                                        <div class="seller-field-error" data-error-for="pincode">@error('pincode'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="pan_number">PAN Number <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-card-text seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="pan_number"
                                                name="pan_number"
                                                class="seller-control text-uppercase @error('pan_number') is-invalid @enderror"
                                                value="{{ $val('pan_number') }}"
                                                placeholder="ABCDE1234F"
                                                maxlength="10"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="pan_number">@error('pan_number'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="gstin">GSTIN (Optional for Exempt Sellers)</label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-receipt seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="gstin"
                                                name="gstin"
                                                class="seller-control text-uppercase @error('gstin') is-invalid @enderror"
                                                value="{{ $val('gstin') }}"
                                                placeholder="27ABCDE1234F1Z5"
                                                maxlength="15"
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="gstin">@error('gstin'){{ $message }}@enderror</div>
                                    </div>
                                </div>

                                <div class="seller-wizard-actions">
                                    <button type="button" class="btn-seller-prev" data-prev-step="2">
                                        <i class="bi bi-arrow-left"></i>
                                        Previous
                                    </button>
                                    <button type="button" class="btn-seller-next" data-next-step="3">
                                        Next: Bank &amp; Review
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- STEP 4: BANK DETAILS & REVIEW -->
                            <div class="seller-step-panel {{ $initialStep === 4 ? 'is-active' : '' }}" data-step-panel="4">
                                <div class="seller-panel-title">
                                    <div class="seller-panel-icon"><i class="bi bi-bank"></i></div>
                                    <div>
                                        <h2>Bank Payout Details &amp; Review</h2>
                                        <p>Add your settlement bank account and review your application.</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="seller-label" for="bank_account_name">Account Holder Name <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-person-check seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="bank_account_name"
                                                name="bank_account_name"
                                                class="seller-control @error('bank_account_name') is-invalid @enderror"
                                                value="{{ $val('bank_account_name') }}"
                                                placeholder="Name as per bank passbook"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="bank_account_name">@error('bank_account_name'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="seller-label" for="bank_name">Bank Name <span>*</span></label>
                                        <div class="seller-input-group">
                                            <i class="bi bi-bank2 seller-input-icon"></i>
                                            <input
                                                type="text"
                                                id="bank_name"
                                                name="bank_name"
                                                class="seller-control @error('bank_name') is-invalid @enderror"
                                                value="{{ $val('bank_name') }}"
                                                placeholder="e.g. State Bank of India"
                                                required
                                            />
                                        </div>
                                        <div class="seller-field-error" data-error-for="bank_name">@error('bank_name'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="seller-label" for="bank_account_number">Account Number <span>*</span></label>
                                        <input
                                            type="text"
                                            id="bank_account_number"
                                            name="bank_account_number"
                                            class="seller-control @error('bank_account_number') is-invalid @enderror"
                                            value="{{ $val('bank_account_number') }}"
                                            placeholder="9 to 18 digits"
                                            maxlength="18"
                                            inputmode="numeric"
                                            required
                                        />
                                        <div class="seller-field-error" data-error-for="bank_account_number">@error('bank_account_number'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="seller-label" for="bank_account_number_confirmation">Confirm Account No. <span>*</span></label>
                                        <input
                                            type="text"
                                            id="bank_account_number_confirmation"
                                            name="bank_account_number_confirmation"
                                            class="seller-control"
                                            value="{{ old('bank_account_number_confirmation', $val('bank_account_number')) }}"
                                            placeholder="Re-enter account number"
                                            maxlength="18"
                                            inputmode="numeric"
                                            required
                                        />
                                        <div class="seller-field-error" data-error-for="bank_account_number_confirmation"></div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="seller-label" for="ifsc_code">IFSC Code <span>*</span></label>
                                        <input
                                            type="text"
                                            id="ifsc_code"
                                            name="ifsc_code"
                                            class="seller-control text-uppercase @error('ifsc_code') is-invalid @enderror"
                                            value="{{ $val('ifsc_code') }}"
                                            placeholder="SBIN0001234"
                                            maxlength="11"
                                            required
                                        />
                                        <div class="seller-field-error" data-error-for="ifsc_code">@error('ifsc_code'){{ $message }}@enderror</div>
                                    </div>
                                </div>

                                <!-- LIVE REVIEW SUMMARY -->
                                <div class="seller-review-box">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0 fw-bold fs-6 text-dark">
                                            <i class="bi bi-clipboard2-check text-primary me-2"></i>Application Review Summary
                                        </h5>
                                        <span class="badge bg-primary-subtle text-primary">Auto-synced</span>
                                    </div>

                                    <div class="seller-review-grid">
                                        <div class="seller-review-card">
                                            <div class="seller-review-card-head">
                                                <h6>Personal Details</h6>
                                                <button type="button" class="seller-review-edit" data-jump-step="1">Edit</button>
                                            </div>
                                            <dl>
                                                <dt>Name</dt>
                                                <dd id="review_full_name">—</dd>
                                                <dt>Email</dt>
                                                <dd id="review_email">—</dd>
                                                <dt>Mobile</dt>
                                                <dd id="review_phone">—</dd>
                                            </dl>
                                        </div>

                                        <div class="seller-review-card">
                                            <div class="seller-review-card-head">
                                                <h6>Shop Details</h6>
                                                <button type="button" class="seller-review-edit" data-jump-step="2">Edit</button>
                                            </div>
                                            <dl>
                                                <dt>Shop Name</dt>
                                                <dd id="review_shop_name">—</dd>
                                                <dt>Store Handle</dt>
                                                <dd id="review_shop_slug">—</dd>
                                                <dt>Category</dt>
                                                <dd id="review_primary_category">—</dd>
                                            </dl>
                                        </div>

                                        <div class="seller-review-card">
                                            <div class="seller-review-card-head">
                                                <h6>Address &amp; KYC</h6>
                                                <button type="button" class="seller-review-edit" data-jump-step="3">Edit</button>
                                            </div>
                                            <dl>
                                                <dt>Location</dt>
                                                <dd id="review_location">—</dd>
                                                <dt>PAN</dt>
                                                <dd id="review_pan_number">—</dd>
                                                <dt>GSTIN</dt>
                                                <dd id="review_gstin">Not provided</dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input @error('agree_terms') is-invalid @enderror"
                                            type="checkbox"
                                            id="agree_terms"
                                            name="agree_terms"
                                            value="1"
                                            @checked(old('agree_terms'))
                                            required
                                        />
                                        <label class="form-check-label small" for="agree_terms">
                                            I confirm that all provided business, KYC, and bank details are accurate and I agree to the DivyaMart Seller Terms &amp; Marketplace Policy.
                                        </label>
                                    </div>
                                    <div class="seller-field-error" data-error-for="agree_terms">@error('agree_terms'){{ $message }}@enderror</div>
                                </div>

                                <div class="seller-wizard-actions">
                                    <button type="button" class="btn-seller-prev" data-prev-step="3">
                                        <i class="bi bi-arrow-left"></i>
                                        Previous
                                    </button>
                                    <button type="submit" class="btn-seller-submit" id="sellerSubmitBtn">
                                        <i class="bi bi-check2-circle"></i>
                                        Submit Seller Application
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="col-lg-4">
                <div class="seller-side-card mb-4">
                    <h3>Why Sell on DivyaMart?</h3>

                    <div class="seller-perk">
                        <div class="seller-perk-icon"><i class="bi bi-lightning-charge"></i></div>
                        <div>
                            <h6>Fast Seller Approval</h6>
                            <p>Digital KYC verification with transparent application tracking.</p>
                        </div>
                    </div>

                    <div class="seller-perk">
                        <div class="seller-perk-icon"><i class="bi bi-wallet2"></i></div>
                        <div>
                            <h6>Direct Bank Settlements</h6>
                            <p>Automated payouts directly into your verified bank account.</p>
                        </div>
                    </div>

                    <div class="seller-perk">
                        <div class="seller-perk-icon"><i class="bi bi-truck"></i></div>
                        <div>
                            <h6>Pan-India Delivery Reach</h6>
                            <p>Reach electronics, EV, and Puja customers across India.</p>
                        </div>
                    </div>

                    <div class="seller-perk">
                        <div class="seller-perk-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <h6>Dedicated Vendor Portal</h6>
                            <p>Manage inventory, orders, coupons, and analytics in one place.</p>
                        </div>
                    </div>
                </div>

                <div class="seller-side-card">
                    <h3>Onboarding Checklist</h3>
                    <ul class="list-unstyled small text-muted mb-0 d-grid gap-2">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Valid Email &amp; 10-digit Mobile</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Store Name &amp; Category</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>PAN Card (and GSTIN if applicable)</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Active Bank Account &amp; IFSC Code</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("sellerOnboardingForm");
    if (!form) return;

    const totalSteps = 4;
    let currentStep = {{ $initialStep }};
    let maxReachedStep = Math.max(currentStep, {{ $savedStep }});
    let slugManuallyEdited = {{ $val('shop_slug') !== '' ? 'true' : 'false' }};

    const csrfToken = form.querySelector('input[name="_token"]').value;
    const validateUrl = @json(route('seller.join.validate-step'));
    const progressFill = document.getElementById("sellerProgressFill");
    const globalAlert = document.getElementById("sellerGlobalAlert");
    const submitBtn = document.getElementById("sellerSubmitBtn");

    function slugify(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, "")
            .replace(/\s+/g, "-")
            .replace(/-+/g, "-")
            .replace(/^-|-$/g, "");
    }

    function clearErrors(scopeElement) {
        globalAlert.classList.add("d-none");
        globalAlert.textContent = "";

        scopeElement.querySelectorAll(".is-invalid").forEach(function (el) {
            el.classList.remove("is-invalid");
        });
        scopeElement.querySelectorAll("[data-error-for]").forEach(function (el) {
            el.textContent = "";
        });
    }

    function applyErrors(errors) {
        let firstField = null;
        Object.entries(errors).forEach(function ([field, messages]) {
            const input = form.querySelector('[name="' + field + '"]');
            const errBox = form.querySelector('[data-error-for="' + field + '"]');
            const msg = Array.isArray(messages) ? messages[0] : String(messages);

            if (input) {
                if (field === "shop_slug") {
                    input.closest(".seller-slug-box")?.classList.add("is-invalid");
                } else {
                    input.classList.add("is-invalid");
                }
                if (!firstField) firstField = input;
            }
            if (errBox) {
                errBox.textContent = msg;
            }
        });

        if (firstField) {
            firstField.focus({ preventScroll: false });
        }
    }

    function syncReviewSummary() {
        const getVal = (id, fallback = "—") => {
            const el = document.getElementById(id);
            const val = el ? el.value.trim() : "";
            return val !== "" ? val : fallback;
        };

        document.getElementById("review_full_name").textContent = getVal("full_name");
        document.getElementById("review_email").textContent = getVal("email");
        document.getElementById("review_phone").textContent = getVal("phone");

        document.getElementById("review_shop_name").textContent = getVal("shop_name");
        const slugVal = getVal("shop_slug", "");
        document.getElementById("review_shop_slug").textContent = slugVal ? "divyamart.com/store/" + slugVal : "—";
        document.getElementById("review_primary_category").textContent = getVal("primary_category");

        const city = getVal("city", "");
        const state = getVal("state", "");
        const pincode = getVal("pincode", "");
        const loc = [city, state, pincode].filter(Boolean).join(", ");
        document.getElementById("review_location").textContent = loc || "—";
        document.getElementById("review_pan_number").textContent = getVal("pan_number").toUpperCase();
        document.getElementById("review_gstin").textContent = getVal("gstin", "Not provided").toUpperCase();
    }

    function goToStep(step) {
        currentStep = Math.max(1, Math.min(totalSteps, step));
        maxReachedStep = Math.max(maxReachedStep, currentStep);

        document.querySelectorAll("[data-step-panel]").forEach(function (panel) {
            const panelStep = Number(panel.dataset.stepPanel);
            panel.classList.toggle("is-active", panelStep === currentStep);
        });

        document.querySelectorAll("[data-step-tab]").forEach(function (tab) {
            const tabStep = Number(tab.dataset.stepTab);
            const badge = tab.querySelector("[data-step-badge]");
            tab.classList.toggle("is-active", tabStep === currentStep);
            tab.classList.toggle("is-completed", tabStep < currentStep);
            tab.classList.toggle("is-clickable", tabStep <= maxReachedStep && tabStep !== currentStep);

            if (badge) {
                badge.innerHTML = tabStep < currentStep ? '<i class="bi bi-check-lg"></i>' : String(tabStep);
            }
        });

        if (progressFill) {
            progressFill.style.width = ((currentStep / totalSteps) * 100) + "%";
        }

        if (currentStep === 4) {
            syncReviewSummary();
        }

        window.scrollTo({ top: document.querySelector(".seller-wizard-card").offsetTop - 24, behavior: "smooth" });
    }

    async function validateStepAndAdvance(step, button) {
        const panel = form.querySelector('[data-step-panel="' + step + '"]');
        clearErrors(panel);

        // Build FormData for just this step's inputs
        const payload = new FormData();
        payload.append("_token", csrfToken);
        payload.append("step", String(step));

        panel.querySelectorAll("input, select, textarea").forEach(function (field) {
            if (!field.name) return;
            if (field.type === "file") {
                if (field.files && field.files[0]) {
                    payload.append(field.name, field.files[0]);
                }
            } else if (field.type === "checkbox") {
                if (field.checked) payload.append(field.name, field.value);
            } else {
                payload.append(field.name, field.value);
            }
        });

        const originalHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Validating...';

        try {
            const response = await fetch(validateUrl, {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: payload,
            });

            const data = await response.json();

            if (!response.ok) {
                if (data.errors) {
                    applyErrors(data.errors);
                } else {
                    globalAlert.textContent = data.message || "Validation failed. Please check your inputs.";
                    globalAlert.classList.remove("d-none");
                }
                return;
            }

            goToStep(data.next_step || step + 1);
        } catch (err) {
            globalAlert.textContent = "Unable to verify step right now. Please check your connection and try again.";
            globalAlert.classList.remove("d-none");
        } finally {
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    }

    // Next buttons
    form.querySelectorAll("[data-next-step]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const step = Number(btn.dataset.nextStep);
            validateStepAndAdvance(step, btn);
        });
    });

    // Previous buttons
    form.querySelectorAll("[data-prev-step]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            clearErrors(form);
            goToStep(Number(btn.dataset.prevStep));
        });
    });

    // Jump from summary Edit buttons or completed step tabs
    form.querySelectorAll("[data-jump-step]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            goToStep(Number(btn.dataset.jumpStep));
        });
    });

    document.querySelectorAll("[data-step-tab]").forEach(function (tab) {
        tab.addEventListener("click", function () {
            const target = Number(tab.dataset.stepTab);
            if (target <= maxReachedStep && target !== currentStep) {
                goToStep(target);
            }
        });
    });

    // Password toggle
    form.querySelectorAll("[data-toggle-pw]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            const input = document.getElementById(btn.dataset.togglePw);
            const icon = btn.querySelector("i");
            if (!input || !icon) return;
            const isPw = input.type === "password";
            input.type = isPw ? "text" : "password";
            icon.classList.toggle("bi-eye", !isPw);
            icon.classList.toggle("bi-eye-slash", isPw);
        });
    });

    // Auto slug from shop name
    const shopNameInput = document.getElementById("shop_name");
    const shopSlugInput = document.getElementById("shop_slug");
    if (shopNameInput && shopSlugInput) {
        shopNameInput.addEventListener("input", function () {
            if (!slugManuallyEdited) {
                shopSlugInput.value = slugify(shopNameInput.value);
            }
        });
        shopSlugInput.addEventListener("input", function () {
            slugManuallyEdited = shopSlugInput.value.trim() !== "";
        });
    }

    // Shop description counter
    const descInput = document.getElementById("shop_description");
    const descCounter = document.getElementById("shopDescCounter");
    if (descInput && descCounter) {
        const updateCounter = () => {
            descCounter.textContent = descInput.value.length + " / 500";
        };
        descInput.addEventListener("input", updateCounter);
        updateCounter();
    }

    // Logo preview
    const logoInput = document.getElementById("shop_logo");
    const logoPreview = document.getElementById("shopLogoPreview");
    if (logoInput && logoPreview) {
        logoInput.addEventListener("change", function () {
            const file = logoInput.files && logoInput.files[0];
            if (!file) {
                logoPreview.innerHTML = '<i class="bi bi-image"></i>';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                logoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Shop logo preview" />';
            };
            reader.readAsDataURL(file);
        });
    }

    // Auto uppercase PAN / GSTIN / IFSC
    ["pan_number", "gstin", "ifsc_code"].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener("input", function () {
                el.value = el.value.toUpperCase();
            });
        }
    });

    // Final submit via fetch for smooth per-step error handling
    form.addEventListener("submit", async function (e) {
        e.preventDefault();
        clearErrors(form);

        const originalHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';

        try {
            const response = await fetch(form.action, {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: new FormData(form),
            });

            const data = await response.json();

            if (!response.ok) {
                if (data.error_step) {
                    goToStep(Number(data.error_step));
                }
                if (data.errors) {
                    applyErrors(data.errors);
                } else {
                    globalAlert.textContent = data.message || "Unable to submit your application. Please review your details.";
                    globalAlert.classList.remove("d-none");
                }
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
                return;
            }

            if (data.redirect) {
                window.location.href = data.redirect;
            }
        } catch (err) {
            // Fallback to normal form submit if fetch fails unexpectedly
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
            form.submit();
        }
    });

    goToStep(currentStep);
});
</script>
@endpush
