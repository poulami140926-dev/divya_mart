@extends('layouts.app')

@section('title', 'Checkout | DivyaMart')

@section('content')
<section class="checkout-section">
      <div class="container">
        <div class="checkout-heading">
          <span>SECURE CHECKOUT</span>
          <h2>Complete Your <em>Order</em></h2>
          <p>Just a few more steps to get your favourite products.</p>
        </div>

        <a href="{{ route('cart') }}" class="back-to-cart">
          <i class="bi bi-arrow-left"></i> Back to Cart
        </a>

        <form id="checkoutForm">
          <div class="row g-4">
            <!-- Left: Checkout Forms -->
            <div class="col-lg-8">
              <!-- Customer Information -->
              <div class="checkout-card">
                <div class="checkout-card-title">
                  <div class="step-icon">
                    <i class="bi bi-person"></i>
                  </div>
                  <div>
                    <h4>Customer Information</h4>
                    <p>Enter your contact details</p>
                  </div>
                </div>

                <div class="row g-3 checkout-form">
                  <div class="col-md-6">
                    <label>Full Name *</label>
                    <input
                      type="text"
                      class="form-control"
                      name="fullName"
                      placeholder="Enter your full name"
                      required
                    />
                  </div>

                  <div class="col-md-6">
                    <label>Mobile Number *</label>
                    <input
                      type="tel"
                      class="form-control"
                      name="mobile"
                      placeholder="Enter mobile number"
                      pattern="[0-9]{10}"
                      maxlength="10"
                      required
                    />
                  </div>

                  <div class="col-12">
                    <label>Email Address *</label>
                    <input
                      type="email"
                      class="form-control"
                      name="email"
                      placeholder="Enter email address"
                      required
                    />
                  </div>
                </div>
              </div>

              <!-- Delivery Address -->
              <div class="checkout-card">
                <div class="checkout-card-title">
                  <div class="step-icon">
                    <i class="bi bi-geo-alt"></i>
                  </div>
                  <div>
                    <h4>Delivery Address</h4>
                    <p>Where should we deliver your order?</p>
                  </div>
                </div>

                <div class="checkout-form">
                  <div class="mb-3">
                    <label>House / Street Address *</label>
                    <textarea
                      class="form-control"
                      name="address"
                      placeholder="House no, street, area..."
                      required
                    ></textarea>
                  </div>

                  <div class="row g-3">
                    <div class="col-md-6">
                      <label>State *</label>
                      <select class="form-select" name="state" required>
                        <option value="">Select State</option>
                        <option>West Bengal</option>
                        <option>Bihar</option>
                        <option>Jharkhand</option>
                        <option>Odisha</option>
                        <option>Delhi</option>
                        <option>Maharashtra</option>
                        <option>Uttar Pradesh</option>
                      </select>
                    </div>

                    <div class="col-md-6">
                      <label>City *</label>
                      <input
                        type="text"
                        class="form-control"
                        name="city"
                        placeholder="Enter city"
                        required
                      />
                    </div>

                    <div class="col-md-6">
                      <label>PIN Code *</label>
                      <input
                        type="text"
                        class="form-control"
                        name="pincode"
                        placeholder="6 digit PIN code"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        required
                      />
                    </div>

                    <div class="col-md-6">
                      <label>Landmark</label>
                      <input
                        type="text"
                        class="form-control"
                        name="landmark"
                        placeholder="Nearby landmark"
                      />
                    </div>
                  </div>

                  <div class="form-check mt-3">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      id="saveAddress"
                      name="saveAddress"
                    />
                    <label
                      class="form-check-label"
                      for="saveAddress"
                      style="font-size: 12px; color: #66565e"
                    >
                      Save this address for future orders
                    </label>
                  </div>
                </div>
              </div>

              <!-- Payment Method -->
              <div class="checkout-card">
                <div class="checkout-card-title">
                  <div class="step-icon">
                    <i class="bi bi-credit-card"></i>
                  </div>
                  <div>
                    <h4>Payment Method</h4>
                    <p>Select your preferred payment option</p>
                  </div>
                </div>

                <label class="payment-option">
                  <input
                    type="radio"
                    name="paymentMethod"
                    value="COD"
                    checked
                    required
                  />
                  <i class="bi bi-cash-coin"></i>
                  <span>
                    <strong>Cash on Delivery</strong>
                    <small>Pay when your order arrives</small>
                  </span>
                </label>

                <label class="payment-option">
                  <input type="radio" name="paymentMethod" value="UPI" />
                  <i class="bi bi-qr-code-scan"></i>
                  <span>
                    <strong>UPI Payment</strong>
                    <small>Pay using UPI apps</small>
                  </span>
                </label>

                <label class="payment-option">
                  <input type="radio" name="paymentMethod" value="CARD" />
                  <i class="bi bi-credit-card-2-front"></i>
                  <span>
                    <strong>Credit / Debit Card</strong>
                    <small>Secure card payment</small>
                  </span>
                </label>

                <label class="payment-option">
                  <input type="radio" name="paymentMethod" value="NETBANKING" />
                  <i class="bi bi-bank"></i>
                  <span>
                    <strong>Net Banking</strong>
                    <small>Pay through your bank</small>
                  </span>
                </label>
              </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="col-lg-4">
              <div class="checkout-summary">
                <h4>Order Summary</h4>

                <div class="checkout-product">
                  <img src="{{ asset('img/product-1.png') }}" alt="" />
                  <div class="checkout-product-info">
                    <h6>Wireless Bluetooth Headphone</h6>
                    <small>Qty: 1 × ₹1,599</small>
                  </div>
                  <div class="checkout-product-price">₹1,599</div>
                </div>

                <div class="checkout-product">
                  <img src="{{ asset('img/product-2.png') }}" alt="" />
                  <div class="checkout-product-info">
                    <h6>Premium Astrology Yantra</h6>
                    <small>Qty: 2 × ₹849</small>
                  </div>
                  <div class="checkout-product-price">₹1,698</div>
                </div>

                <div class="checkout-product">
                  <img src="{{ asset('img/product-3.png') }}" alt="" />
                  <div class="checkout-product-info">
                    <h6>Traditional Puja Thali Set</h6>
                    <small>Qty: 1 × ₹699</small>
                  </div>
                  <div class="checkout-product-price">₹699</div>
                </div>

                <div class="checkout-summary-divider"></div>

                <div class="checkout-coupon">
                  <input type="text" placeholder="Coupon code" />
                  <button type="button">Apply</button>
                </div>

                <div class="checkout-summary-row">
                  <span>Subtotal</span>
                  <strong>₹3,996</strong>
                </div>

                <div class="checkout-summary-row">
                  <span>Discount</span>
                  <strong class="saving">− ₹200</strong>
                </div>

                <div class="checkout-summary-row">
                  <span>Shipping</span>
                  <strong style="color: #23965d">FREE</strong>
                </div>

                <div class="checkout-summary-row">
                  <span>GST</span>
                  <strong>₹0</strong>
                </div>

                <div class="checkout-summary-divider"></div>

                <div class="checkout-total">
                  <span>Total Payable</span>
                  <strong>₹3,796</strong>
                </div>

                <button type="submit" class="place-order-btn" onclick="window.location.href='{{ route('order.success') }}'">
                  Place Order <i class="bi bi-arrow-right"></i>
                </button>

                <div class="checkout-security">
                  <i class="bi bi-shield-lock-fill"></i>
                  Secure & Safe Checkout
                </div>

                <p class="checkout-terms">
                  By placing your order, you agree to our
                  <a href="{{ route('terms-and-conditions') }}">Terms & Conditions</a> and
                  <a href="{{ route('privacy-policy') }}">Privacy Policy</a>.
                </p>
              </div>
            </div>
          </div>
        </form>
      </div>
    </section>

    <!-- Add your existing website footer here -->
@endsection
