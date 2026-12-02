@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<section class="wishlist-section">
      <div class="container">
        <!-- Page Heading -->
        <div class="wishlist-heading">
          <div>
            <span class="wishlist-subtitle">YOUR FAVOURITES</span>
            <h2>My Wishlist <span>♡</span></h2>
            <p>All the products you love, saved in one place.</p>
          </div>

          <div class="wishlist-count">
            <i class="bi bi-heart-fill"></i>
            <span>4 Items Saved</span>
          </div>
        </div>

        <!-- Wishlist Toolbar -->
        <div class="wishlist-toolbar">
          <span><strong>4 Products</strong> in your wishlist</span>

          <button class="clear-wishlist">
            <i class="bi bi-trash3"></i> Clear Wishlist
          </button>
        </div>

        <!-- Wishlist Products -->
        <div class="row g-4">
          <!-- Product 1 -->
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="wishlist-card">
              <button class="wishlist-remove">
                <i class="bi bi-x-lg"></i>
              </button>

              <div class="wishlist-product-img">
                <span class="wishlist-offer">-20%</span>
                <img src="{{ asset('img/product-1.png') }}" alt="Wireless Headphone" />
              </div>

              <div class="wishlist-product-info">
                <span class="wishlist-category">Electronics</span>
                <h5>Wireless Bluetooth Headphone</h5>

                <div class="wishlist-rating">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-half"></i>
                  <span>(24)</span>
                </div>

                <div class="wishlist-price">
                  <strong>₹1,599</strong>
                  <del>₹1,999</del>
                </div>

                <div class="wishlist-stock">
                  <i class="bi bi-check-circle-fill"></i> In Stock
                </div>

                <button class="wishlist-cart-btn">
                  <i class="bi bi-cart3"></i> Add to Cart
                </button>
              </div>
            </div>
          </div>

          <!-- Product 2 -->
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="wishlist-card">
              <button class="wishlist-remove">
                <i class="bi bi-x-lg"></i>
              </button>

              <div class="wishlist-product-img">
                <span class="wishlist-offer">-15%</span>
                <img src="{{ asset('img/product-2.png') }}" alt="Astrology Product" />
              </div>

              <div class="wishlist-product-info">
                <span class="wishlist-category">Astrology</span>
                <h5>Premium Astrology Yantra</h5>

                <div class="wishlist-rating">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star"></i>
                  <span>(18)</span>
                </div>

                <div class="wishlist-price">
                  <strong>₹849</strong>
                  <del>₹999</del>
                </div>

                <div class="wishlist-stock">
                  <i class="bi bi-check-circle-fill"></i> In Stock
                </div>

                <button class="wishlist-cart-btn">
                  <i class="bi bi-cart3"></i> Add to Cart
                </button>
              </div>
            </div>
          </div>

          <!-- Product 3 -->
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="wishlist-card">
              <button class="wishlist-remove">
                <i class="bi bi-x-lg"></i>
              </button>

              <div class="wishlist-product-img">
                <img src="{{ asset('img/product-3.png') }}" alt="Puja Accessories" />
              </div>

              <div class="wishlist-product-info">
                <span class="wishlist-category">Puja Accessories</span>
                <h5>Traditional Puja Thali Set</h5>

                <div class="wishlist-rating">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <span>(32)</span>
                </div>

                <div class="wishlist-price">
                  <strong>₹699</strong>
                  <del>₹799</del>
                </div>

                <div class="wishlist-stock">
                  <i class="bi bi-check-circle-fill"></i> In Stock
                </div>

                <button class="wishlist-cart-btn">
                  <i class="bi bi-cart3"></i> Add to Cart
                </button>
              </div>
            </div>
          </div>

          <!-- Product 4 -->
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="wishlist-card">
              <button class="wishlist-remove">
                <i class="bi bi-x-lg"></i>
              </button>

              <div class="wishlist-product-img">
                <span class="wishlist-offer">-10%</span>
                <img src="{{ asset('img/product-4.png') }}" alt="EV Accessories" />
              </div>

              <div class="wishlist-product-info">
                <span class="wishlist-category">EV Products</span>
                <h5>Electric Vehicle Charger</h5>

                <div class="wishlist-rating">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star"></i>
                  <span>(12)</span>
                </div>

                <div class="wishlist-price">
                  <strong>₹2,699</strong>
                  <del>₹2,999</del>
                </div>

                <div class="wishlist-stock">
                  <i class="bi bi-check-circle-fill"></i> In Stock
                </div>

                <button class="wishlist-cart-btn">
                  <i class="bi bi-cart3"></i> Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
