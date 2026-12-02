@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<section class="all-products-section">
      <div class="container">
        <!-- PAGE HEADING -->
        <div class="all-products-heading">
          <div>
            <span>DISCOVER OUR COLLECTION</span>
            <h2>Explore <strong>All Products</strong></h2>
            <p>Find everything you need, all in one place.</p>
          </div>

          <div class="all-products-sort">
            <select>
              <option>Sort By: Featured</option>
              <option>Price: Low to High</option>
              <option>Price: High to Low</option>
              <option>Newest First</option>
              <option>Best Selling</option>
            </select>
          </div>
        </div>

        <!-- CATEGORY QUICK LINKS -->
        <div class="all-category-links">
          <a href="#" class="active">All Products</a>
          <a href="#">Electronics</a>
          <a href="#">Astrology</a>
          <a href="#">Puja Accessories</a>
          <a href="#">EV Products</a>
        </div>

        <!-- PRODUCT COUNT -->
        <div class="all-products-toolbar">
          <p>Showing <strong>1–12</strong> of <strong>120 Products</strong></p>
        </div>

        <!-- PRODUCT GRID -->
        <div class="row g-3 g-md-4">
          <!-- PRODUCT 1 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <span class="all-discount">20% OFF</span>
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-1.png') }}" alt="Wireless Headphone" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">ELECTRONICS</span>
                <h6>Premium Wireless Bluetooth Headphone</h6>
                <div class="all-rating">★★★★★ <small>(24)</small></div>
                <div class="all-price">₹1,599 <del>₹1,999</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 2 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <span class="all-discount">15% OFF</span>
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-2.png') }}" alt="Smart Watch" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">ELECTRONICS</span>
                <h6>Smart Watch With Fitness Tracking</h6>
                <div class="all-rating">★★★★★ <small>(18)</small></div>
                <div class="all-price">₹2,499 <del>₹2,999</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 3 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <span class="all-discount">10% OFF</span>
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-3.png') }}" alt="Astrology Product" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">ASTROLOGY</span>
                <h6>Premium Astrology Yantra</h6>
                <div class="all-rating">★★★★★ <small>(12)</small></div>
                <div class="all-price">₹899 <del>₹999</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 4 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <span class="all-discount">25% OFF</span>
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-4.png') }}" alt="Puja Accessories" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">PUJA ACCESSORIES</span>
                <h6>Traditional Puja Thali Set</h6>
                <div class="all-rating">★★★★★ <small>(32)</small></div>
                <div class="all-price">₹749 <del>₹999</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 5 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-5.png') }}" alt="LED Bulb" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">ELECTRONICS</span>
                <h6>Premium LED Smart Light Bulb</h6>
                <div class="all-rating">★★★★☆ <small>(16)</small></div>
                <div class="all-price">₹399 <del>₹499</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 6 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <span class="all-discount">12% OFF</span>
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-6.png') }}" alt="Puja Lamp" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">PUJA ACCESSORIES</span>
                <h6>Decorative Brass Puja Diya</h6>
                <div class="all-rating">★★★★★ <small>(20)</small></div>
                <div class="all-price">₹699 <del>₹799</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 7 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-7.png') }}" alt="EV Charger" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">EV PRODUCTS</span>
                <h6>Electric Vehicle Charging Accessories</h6>
                <div class="all-rating">★★★★☆ <small>(9)</small></div>
                <div class="all-price">₹3,499 <del>₹3,999</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 8 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="all-product-card">
              <div class="all-product-image">
                <span class="all-discount">18% OFF</span>
                <button class="all-wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img src="{{ asset('img/product-8.png') }}" alt="Astrology Beads" />
              </div>
              <div class="all-product-info">
                <span class="all-product-category">ASTROLOGY</span>
                <h6>Natural Rudraksha Beads Mala</h6>
                <div class="all-rating">★★★★★ <small>(28)</small></div>
                <div class="all-price">₹1,149 <del>₹1,399</del></div>
                <button class="all-cart-btn">
                  <i class="bi bi-cart3"></i> Add To Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- PAGINATION -->
        <div class="all-pagination">
          <button disabled><i class="bi bi-chevron-left"></i></button>
          <button class="active">1</button>
          <button>2</button>
          <button>3</button>
          <button>4</button>
          <button><i class="bi bi-chevron-right"></i></button>
        </div>
      </div>
    </section>
@endsection
