@extends('layouts.app')

@section('title', 'DivyaMart')

@push('styles_before')
    <link rel="stylesheet" href="{{ asset('css/product-details.css') }}" />
@endpush

@section('content')
<!-- BREADCRUMB -->
    <section class="breadcrumb-section">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Audio & Accessories</a></li>
            <li class="breadcrumb-item active">Product Details</li>
          </ol>
        </nav>
      </div>
    </section>

    <!-- PRODUCT DETAILS -->
    <section class="product-details-section">
      <div class="container">
        <div class="row g-4">
          <!-- IMAGE GALLERY -->
          <div class="col-lg-6">
            <div class="product-gallery">
              <div class="main-image-box" id="imageBox">
                <img
                  id="mainProductImage"
                  src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=900"
                  alt="Wireless Headphones"
                />

                <div class="zoom-controls">
                  <button type="button" onclick="zoomIn()" aria-label="Zoom in">
                    <i class="bi bi-plus-lg"></i>
                  </button>
                  <button
                    type="button"
                    onclick="zoomOut()"
                    aria-label="Zoom out"
                  >
                    <i class="bi bi-dash-lg"></i>
                  </button>
                  <button
                    type="button"
                    onclick="resetZoom()"
                    aria-label="Reset zoom"
                  >
                    <i class="bi bi-arrows-fullscreen"></i>
                  </button>
                </div>
              </div>

              <div class="product-thumbnails">
                <img
                  class="active"
                  onclick="changeImage(this)"
                  src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200"
                  alt="Headphones front"
                />

                <img
                  onclick="changeImage(this)"
                  src="https://images.unsplash.com/photo-1484704849700-f032a568e944?w=200"
                  alt="Headphones side"
                />

                <img
                  onclick="changeImage(this)"
                  src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=200"
                  alt="Headphones"
                />

                <img
                  onclick="changeImage(this)"
                  src="https://images.unsplash.com/photo-1583394838336-acd977736f90?w=200"
                  alt="Headphones detail"
                />
              </div>
            </div>
          </div>

          <!-- PRODUCT INFORMATION -->
          <div class="col-lg-6">
            <div class="product-info-details">
              <span class="product-category">AUDIO & ACCESSORIES</span>

              <h1 class="product-title">
                Premium Wireless Bluetooth Headphones
              </h1>

              <div class="product-rating">
                <span class="stars">★★★★★</span>
                <span>4.8</span>
                <small>(120 Reviews)</small>
              </div>

              <div class="product-price-details">
                <span class="current-price">₹1,499</span>
                <del class="old-price">₹1,899</del>
                <span class="discount-label">20% OFF</span>
              </div>

              <div class="tax-info">Inclusive of all taxes</div>

              <div class="product-description">
                Experience premium sound quality with these wireless Bluetooth
                headphones. Designed for comfort, clear audio and long-lasting
                battery performance. Perfect for music, gaming and everyday use.
              </div>

              <div class="stock-status">
                <i class="bi bi-check-circle-fill"></i>
                In Stock - Ready to Ship
              </div>

              <div class="purchase-row">
                <strong>Quantity:</strong>

                <div class="quantity-box">
                  <button type="button" onclick="changeQty(-1)">−</button>
                  <input
                    type="number"
                    id="quantity"
                    value="1"
                    min="1"
                    max="99"
                  />
                  <button type="button" onclick="changeQty(1)">+</button>
                </div>
              </div>

              <div class="action-buttons">
                <button class="add-cart-btn" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i>
                  ADD TO CART
                </button>

                <button class="buy-now-btn" onclick="buyNow()">
                  <i class="bi bi-lightning-fill"></i>
                  BUY NOW
                </button>

                <button
                  class="wishlist-btn"
                  onclick="toggleWishlist(this)"
                  aria-label="Add to wishlist"
                >
                  <i class="bi bi-heart"></i>
                </button>
              </div>

              <div class="product-features">
                <div class="feature-box">
                  <i class="bi bi-truck"></i>
                  Free Delivery
                </div>

                <div class="feature-box">
                  <i class="bi bi-shield-check"></i>
                  Secure Payment
                </div>

                <div class="feature-box">
                  <i class="bi bi-arrow-repeat"></i>
                  Easy Returns
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- RELATED PRODUCTS - BEFORE FOOTER -->
    <section class="related-section">
      <div class="container">
        <div class="related-heading">
          <div>
            <h3>Related <span>Products</span></h3>
            <small class="text-muted">You may also like these products</small>
          </div>

          <div class="related-controls">
            <button
              type="button"
              onclick="slideRelated(-1)"
              aria-label="Previous products"
            >
              <i class="bi bi-chevron-left"></i>
            </button>

            <button
              type="button"
              onclick="slideRelated(1)"
              aria-label="Next products"
            >
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>

        <div class="related-slider" id="relatedSlider">
          <!-- PRODUCT 1 -->
          <div class="related-item">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">20% OFF</span>
                <button class="wishlist" onclick="toggleWishlist(this)">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                  alt="Headphones"
                />
              </div>
              <div class="related-info">
                <span class="product-category">AUDIO & ACCESSORIES</span>
                <h6>Premium Wireless Bluetooth Headphones</h6>
                <div class="rating">★★★★★ <small>(120)</small></div>
                <div class="product-price">
                  <strong>₹1,499</strong>
                  <del>₹1,899</del>
                </div>
                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 2 -->
          <div class="related-item">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">15% OFF</span>
                <button class="wishlist" onclick="toggleWishlist(this)">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                  alt="Smart Watch"
                />
              </div>
              <div class="related-info">
                <span class="product-category">MOBILE & GADGETS</span>
                <h6>Premium Smart Watch with Fitness Tracker</h6>
                <div class="rating">★★★★★ <small>(85)</small></div>
                <div class="product-price">
                  <strong>₹1,999</strong>
                  <del>₹2,399</del>
                </div>
                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 3 -->
          <div class="related-item">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">10% OFF</span>
                <button class="wishlist" onclick="toggleWishlist(this)">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500"
                  alt="LED Lamp"
                />
              </div>
              <div class="related-info">
                <span class="product-category">HOME APPLIANCES</span>
                <h6>Modern LED Decorative Table Lamp</h6>
                <div class="rating">★★★★★ <small>(64)</small></div>
                <div class="product-price">
                  <strong>₹899</strong>
                  <del>₹999</del>
                </div>
                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 4 -->
          <div class="related-item">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">25% OFF</span>
                <button class="wishlist" onclick="toggleWishlist(this)">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=500"
                  alt="Camera"
                />
              </div>
              <div class="related-info">
                <span class="product-category">ELECTRONICS</span>
                <h6>Compact Digital Photography Camera</h6>
                <div class="rating">★★★★★ <small>(92)</small></div>
                <div class="product-price">
                  <strong>₹4,499</strong>
                  <del>₹5,999</del>
                </div>
                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 5 -->
          <div class="related-item">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">18% OFF</span>
                <button class="wishlist" onclick="toggleWishlist(this)">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=500"
                  alt="Smart Watch"
                />
              </div>
              <div class="related-info">
                <span class="product-category">GADGETS</span>
                <h6>Stylish Digital Smart Watch</h6>
                <div class="rating">★★★★★ <small>(75)</small></div>
                <div class="product-price">
                  <strong>₹1,699</strong>
                  <del>₹2,099</del>
                </div>
                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 6 -->
          <div class="related-item">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">12% OFF</span>
                <button class="wishlist" onclick="toggleWishlist(this)">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500"
                  alt="Bluetooth Speaker"
                />
              </div>
              <div class="related-info">
                <span class="product-category">AUDIO</span>
                <h6>Portable Bluetooth Music Speaker</h6>
                <div class="rating">★★★★★ <small>(105)</small></div>
                <div class="product-price">
                  <strong>₹1,299</strong>
                  <del>₹1,499</del>
                </div>
                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- YOUR WEBSITE FOOTER CAN BE ADDED HERE -->
@endsection
