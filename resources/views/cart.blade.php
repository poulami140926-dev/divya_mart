@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<section class="cart-section">
    <div class="container">

        <!-- Page Heading -->
        <div class="cart-heading">
            <div>
                <span class="cart-subtitle">YOUR SHOPPING BAG</span>
                <h2>Shopping <span>Cart</span></h2>
                <p>Review your items and complete your purchase.</p>
            </div>

            <a href="{{ route('products') }}" class="continue-shopping">
                <i class="bi bi-arrow-left"></i> Continue Shopping
            </a>
        </div>

        <div class="row g-4">

            <!-- Cart Products -->
            <div class="col-lg-8">

                <div class="cart-products-box">

                    <div class="cart-products-header">
                        <span>Product Details</span>
                        <span>Quantity</span>
                        <span>Subtotal</span>
                    </div>

                    <!-- Cart Item 1 -->
                    <div class="cart-item">
                        <div class="cart-product">
                            <div class="cart-product-image">
                                <img src="{{ asset('img/product-1.png') }}" alt="Wireless Headphone">
                            </div>

                            <div class="cart-product-info">
                                <span class="cart-category">Electronics</span>
                                <h5>Wireless Bluetooth Headphone</h5>
                                <div class="cart-product-price">₹1,599</div>
                                <button class="cart-remove">
                                    <i class="bi bi-trash3"></i> Remove
                                </button>
                            </div>
                        </div>

                        <div class="cart-quantity">
                            <button class="qty-minus">−</button>
                            <input type="number" value="1" min="1">
                            <button class="qty-plus">+</button>
                        </div>

                        <div class="cart-subtotal">₹1,599</div>
                    </div>

                    <!-- Cart Item 2 -->
                    <div class="cart-item">
                        <div class="cart-product">
                            <div class="cart-product-image">
                                <img src="{{ asset('img/product-2.png') }}" alt="Astrology Yantra">
                            </div>

                            <div class="cart-product-info">
                                <span class="cart-category">Astrology</span>
                                <h5>Premium Astrology Yantra</h5>
                                <div class="cart-product-price">₹849</div>
                                <button class="cart-remove">
                                    <i class="bi bi-trash3"></i> Remove
                                </button>
                            </div>
                        </div>

                        <div class="cart-quantity">
                            <button class="qty-minus">−</button>
                            <input type="number" value="2" min="1">
                            <button class="qty-plus">+</button>
                        </div>

                        <div class="cart-subtotal">₹1,698</div>
                    </div>

                    <!-- Cart Item 3 -->
                    <div class="cart-item">
                        <div class="cart-product">
                            <div class="cart-product-image">
                                <img src="{{ asset('img/product-3.png') }}" alt="Puja Thali">
                            </div>

                            <div class="cart-product-info">
                                <span class="cart-category">Puja Accessories</span>
                                <h5>Traditional Puja Thali Set</h5>
                                <div class="cart-product-price">₹699</div>
                                <button class="cart-remove">
                                    <i class="bi bi-trash3"></i> Remove
                                </button>
                            </div>
                        </div>

                        <div class="cart-quantity">
                            <button class="qty-minus">−</button>
                            <input type="number" value="1" min="1">
                            <button class="qty-plus">+</button>
                        </div>

                        <div class="cart-subtotal">₹699</div>
                    </div>

                    <div class="cart-bottom-actions">
                        <button class="cart-clear-btn">
                            <i class="bi bi-trash"></i> Clear Cart
                        </button>

                        <a href="{{ route('products') }}">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                    </div>

                </div>

                <!-- Coupon -->
                <div class="cart-coupon-box">
                    <div class="coupon-heading">
                        <i class="bi bi-ticket-perforated"></i>
                        <div>
                            <h5>Have a Coupon Code?</h5>
                            <p>Apply your coupon and save more on your order.</p>
                        </div>
                    </div>

                    <div class="coupon-input-group">
                        <input type="text" placeholder="Enter coupon code">
                        <button type="button">Apply Coupon</button>
                    </div>
                </div>

            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">

                <div class="cart-summary">

                    <h4>Order Summary</h4>

                    <div class="summary-row">
                        <span>Subtotal (4 Items)</span>
                        <strong>₹3,996</strong>
                    </div>

                    <div class="summary-row">
                        <span>Discount</span>
                        <strong class="discount-value">− ₹200</strong>
                    </div>

                    <div class="summary-row">
                        <span>Shipping</span>
                        <strong class="free-shipping">FREE</strong>
                    </div>

                    <div class="summary-row">
                        <span>Tax</span>
                        <strong>₹0</strong>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-total">
                        <span>Total Amount</span>
                        <strong>₹3,796</strong>
                    </div>

                    <button class="checkout-btn" onclick="window.location.href='{{ route('checkout') }}'">
                        Proceed to Checkout
                        <i class="bi bi-arrow-right"></i>
                    </button>

                    <div class="secure-checkout">
                        <i class="bi bi-shield-lock-fill"></i>
                        Secure & Safe Checkout
                    </div>

                    <div class="payment-methods">
                        <span>We Accept</span>
                        <div>
                            <i class="bi bi-credit-card"></i>
                            <i class="bi bi-wallet2"></i>
                            <i class="bi bi-bank"></i>
                        </div>
                    </div>

                </div>

                <!-- Delivery Info -->
                <div class="cart-delivery-info">
                    <div>
                        <i class="bi bi-truck"></i>
                        <span>Free delivery on eligible orders</span>
                    </div>

                    <div>
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Easy returns & replacement</span>
                    </div>

                    <div>
                        <i class="bi bi-headset"></i>
                        <span>Customer support available</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
