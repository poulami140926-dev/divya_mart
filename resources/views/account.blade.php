@extends('layouts.app')

@section('title', 'My Account | DivyaMart')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/account.css') }}" />
@endpush

@section('content')
  @php($user = auth()->guard('web')->user())

  <section class="account-page">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb account-breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">My Account</li>
        </ol>
      </nav>

      <div class="row g-4">
        <aside class="col-lg-3">
          <div class="account-sidebar">
            <div class="account-welcome">
              <div class="account-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
              <div>
                <span>Hello,</span>
                <strong>{{ $user->name }}</strong>
              </div>
            </div>

            <nav class="account-menu" aria-label="Account navigation">
              <a class="active" href="{{ route('account') }}" aria-current="page">
                <i class="bi bi-person"></i>
                <span>Personal Information</span>
                <i class="bi bi-chevron-right"></i>
              </a>
              <a href="{{ route('track') }}">
                <i class="bi bi-box-seam"></i>
                <span>My Orders</span>
                <i class="bi bi-chevron-right"></i>
              </a>
              <a href="{{ route('wishlist') }}">
                <i class="bi bi-heart"></i>
                <span>My Wishlist</span>
                <i class="bi bi-chevron-right"></i>
              </a>
              <a href="{{ route('shopping-guide') }}">
                <i class="bi bi-info-circle"></i>
                <span>Shopping Guide</span>
                <i class="bi bi-chevron-right"></i>
              </a>
            </nav>
          </div>
        </aside>

        <main class="col-lg-9">
          <div class="account-content">
            <div class="account-content-heading">
              <div>
                <span class="account-eyebrow">YOUR DIVYAMART PROFILE</span>
                <h1>Account Overview</h1>
              </div>
              <i class="bi bi-person-badge account-heading-icon" aria-hidden="true"></i>
            </div>

            <section class="account-details" aria-labelledby="personal-details-heading">
              <div class="account-section-heading">
                <h2 id="personal-details-heading">Personal Information</h2>
                <span><i class="bi bi-shield-check"></i> Your account details</span>
              </div>

              <dl class="account-detail-list">
                <div>
                  <dt>Full name</dt>
                  <dd>{{ $user->name }}</dd>
                </div>
                <div>
                  <dt>Email address</dt>
                  <dd>{{ $user->email }}</dd>
                </div>
                <div>
                  <dt>Mobile number</dt>
                  <dd>{{ $user->phone ?: 'Not provided' }}</dd>
                </div>
              </dl>

              <p class="account-contact-note">
                Need to update your details?
                <a href="{{ route('contact') }}">Contact our support team</a>.
              </p>
            </section>

            <div class="account-shortcuts">
              <a href="{{ route('track') }}">
                <span class="account-shortcut-icon"><i class="bi bi-box-seam"></i></span>
                <span><strong>Orders</strong><small>Check your order information</small></span>
                <i class="bi bi-chevron-right"></i>
              </a>
              <a href="{{ route('wishlist') }}">
                <span class="account-shortcut-icon"><i class="bi bi-heart"></i></span>
                <span><strong>Wishlist</strong><small>See products you have saved</small></span>
                <i class="bi bi-chevron-right"></i>
              </a>
            </div>

            <div class="account-logout">
              <div>
                <h2>Sign out of DivyaMart?</h2>
                <p>You can sign in again anytime to access your account.</p>
              </div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="account-logout-button">
                  <i class="bi bi-box-arrow-right"></i>
                  Logout
                </button>
              </form>
            </div>
          </div>
        </main>
      </div>
    </div>
  </section>
@endsection
