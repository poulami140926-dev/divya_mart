@extends('layouts.app')

@section('title', 'Create Account | DivyaMart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
@endpush

@section('content')
<div class="register-page">
      <div class="register-decoration decoration-one"></div>
      <div class="register-decoration decoration-two"></div>

      <div class="container">
        <div class="register-wrapper">
          <!-- LEFT BRAND PANEL -->

          <div class="register-left">
            <div class="register-left-content">
              <span class="register-welcome"> WELCOME TO DivyaMart </span>

              <h1>
                Smart Shopping.<br />
                <span>Better Living.</span>
              </h1>

              <p>
                Join our community and discover amazing electronics, smart
                gadgets, EV accessories and exclusive deals.
              </p>

              <div class="register-benefits">
                <div>
                  <i class="bi bi-check-circle-fill"></i>
                  Exclusive Member Offers
                </div>

                <div>
                  <i class="bi bi-check-circle-fill"></i>
                  Easy Order Tracking
                </div>

                <div>
                  <i class="bi bi-check-circle-fill"></i>
                  Faster Checkout
                </div>

                <div>
                  <i class="bi bi-check-circle-fill"></i>
                  Special Shopping Rewards
                </div>
              </div>

              <div class="register-illustration">
                <i class="bi bi-phone"></i>
                <i class="bi bi-headphones"></i>
                <i class="bi bi-smartwatch"></i>
                <i class="bi bi-lightning-charge"></i>
              </div>
            </div>

            <div class="register-left-footer">
              © 2026 DivyaMart. All Rights Reserved.
            </div>
          </div>

          <!-- RIGHT REGISTER FORM -->

          <div class="register-right">
            <div class="register-form-header">
              <div class="register-icon">
                <i class="bi bi-person-plus"></i>
              </div>

              <h2>Create Your Account</h2>

              <p>Join DivyaMart and start shopping today!</p>
            </div>

            <form id="registerForm" method="POST" action="{{ route('register.store') }}">
              @csrf
              <div class="row g-3">
                <!-- NAME -->

                <div class="col-12">
                  <label>Full Name <span>*</span></label>

                  <div class="register-input">
                    <i class="bi bi-person"></i>

                    <input
                      type="text"
                      name="name"
                      placeholder="Enter your full name"
                      autocomplete="name"
                      value="{{ old('name') }}"
                      required
                    />
                  </div>
                  @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                  <label>Email Address <span>*</span></label>

                  <div class="register-input">
                    <i class="bi bi-envelope"></i>
                    <input
                      type="email"
                      name="email"
                      placeholder="Enter your email address"
                      autocomplete="email"
                      value="{{ old('email') }}"
                      required
                    />
                  </div>
                  @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <!-- PHONE -->

                <div class="col-md-12">
                  <label>Mobile Number <span>*</span></label>

                  <div class="register-input">
                    <i class="bi bi-telephone"></i>

                    <input
                      type="tel"
                      name="phone"
                      placeholder="Mobile number"
                      autocomplete="tel"
                      pattern="[0-9]{10}"
                      maxlength="10"
                      inputmode="numeric"
                      value="{{ old('phone') }}"
                      required
                    />
                  </div>
                  @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <!-- PASSWORD -->

                <div class="col-md-6">
                  <label>Password <span>*</span></label>

                  <div class="register-input">
                    <i class="bi bi-lock"></i>

                    <input
                      type="password"
                      id="password"
                      name="password"
                      placeholder="Create password"
                      autocomplete="new-password"
                      minlength="8"
                      required
                    />

                    <button
                      type="button"
                      class="password-toggle"
                      onclick="togglePassword('password', this)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>
                </div>

                <!-- CONFIRM PASSWORD -->

                <div class="col-md-6">
                  <label>Confirm Password <span>*</span></label>

                  <div class="register-input">
                    <i class="bi bi-shield-lock"></i>

                    <input
                      type="password"
                      id="confirmPassword"
                      name="password_confirmation"
                      placeholder="Confirm password"
                      autocomplete="new-password"
                      minlength="8"
                      required
                    />

                    <button
                      type="button"
                      class="password-toggle"
                      onclick="togglePassword('confirmPassword', this)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>
                </div>
                @error('password')<div class="col-12 text-danger small">{{ $message }}</div>@enderror

                <!-- TERMS -->

                <div class="col-12">
                  <div class="register-terms">
                    <input type="checkbox" id="terms" name="terms" value="1" required />

                    <label for="terms">
                      I agree to the
                      <a href="{{ route('terms-and-conditions') }}">Terms & Conditions</a>
                      and
                      <a href="{{ route('privacy-policy') }}">Privacy Policy</a>.
                    </label>
                  </div>
                  @error('terms')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <!-- REGISTER BUTTON -->

                <div class="col-12">
                  <button type="submit" class="register-submit">
                    CREATE ACCOUNT
                    <i class="bi bi-arrow-right"></i>
                  </button>
                </div>
              </div>
            </form>

            <!-- LOGIN -->

            <div class="register-login">
              Already have an account?

              <a href="{{ route('login') }}">Login Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
