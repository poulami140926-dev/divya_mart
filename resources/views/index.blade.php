@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<!-- HERO -->

    <section class="hero-section">
      <div class="container">
        <div class="row g-3">
          <div class="col-lg-12">
            <div
              id="heroSlider"
              class="carousel slide carousel-fade"
              data-bs-ride="carousel"
              data-bs-interval="4000"
            >
              <div class="carousel-indicators">
                <button
                  type="button"
                  data-bs-target="#heroSlider"
                  data-bs-slide-to="0"
                  class="active"
                ></button>
                <button
                  type="button"
                  data-bs-target="#heroSlider"
                  data-bs-slide-to="1"
                ></button>
                <button
                  type="button"
                  data-bs-target="#heroSlider"
                  data-bs-slide-to="2"
                ></button>
              </div>

              <div class="carousel-inner">
                <!-- SLIDE 1 -->
                <div class="carousel-item active">
                  <div
                    class="hero-main"
                    style="background-image: url({{ asset('img/elec.png') }})"
                  >
                    <div class="hero-overlay"></div>

                    <div class="hero-content">
                      <span class="tag">⚡ MEGA ELECTRONICS SALE</span>
                      <h1>Discover The Future Of Electronics!</h1>
                      <p>
                        Explore smartphones, laptops, smart gadgets and premium
                        electronics at unbeatable prices.
                      </p>
                      <a href="#" class="hero-btn">
                        SHOP ELECTRONICS <i class="bi bi-arrow-right"></i>
                      </a>
                    </div>
                  </div>
                </div>

                <!-- SLIDE 2 -->
                <div class="carousel-item">
                  <div
                    class="hero-main"
                    style="background-image: url({{ asset('img/ev.png') }})"
                  >
                    <div class="hero-overlay"></div>

                    <div class="hero-content">
                      <span class="tag">⚡ POWER YOUR EV JOURNEY</span>
                      <h1>Go Electric. Go Smarter. Go Further!</h1>
                      <p>
                        Discover EV chargers, charging cables, batteries and
                        smart electric vehicle accessories.
                      </p>
                      <a href="#" class="hero-btn">
                        EXPLORE EV PRODUCTS <i class="bi bi-arrow-right"></i>
                      </a>
                    </div>
                  </div>
                </div>

                <!-- SLIDE 3 -->
                <div class="carousel-item">
                  <div
                    class="hero-main"
                    style="background-image: url({{ asset('img/puja.png') }})"
                  >
                    <div class="hero-overlay"></div>

                    <div class="hero-content">
                      <span class="tag">🪔 FESTIVE & PUJA COLLECTION</span>
                      <h1>Bring Light & Devotion To Every Celebration!</h1>
                      <p>
                        Discover LED Diyas, electric Aarti, Mandir Lights,
                        electronic bells and beautiful festive decorations.
                      </p>
                      <a href="#" class="hero-btn">
                        SHOP PUJA COLLECTION <i class="bi bi-arrow-right"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#heroSlider"
                data-bs-slide="prev"
              >
                <span class="carousel-control-prev-icon"></span>
              </button>

              <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#heroSlider"
                data-bs-slide="next"
              >
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CATEGORY -->

    <section class="category-section">
      <div class="container">
        <div class="section-heading">
          <h2>Shop By <span>Category</span></h2>
          <a href="#" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row g-3">
          <div class="col-4 col-md-2">
            <a href="#">
              <div class="category-card">
                <div class="category-icon cat-1">
                  <i class="bi bi-phone"></i>
                </div>
                <h6>Mobile & Gadgets</h6>
              </div>
            </a>
          </div>

          <div class="col-4 col-md-2">
            <a href="#">
              <div class="category-card">
                <div class="category-icon cat-2">
                  <i class="bi bi-tv"></i>
                </div>
                <h6>TV & Entertainment</h6>
              </div>
            </a>
          </div>

          <div class="col-4 col-md-2">
            <a href="#">
              <div class="category-card">
                <div class="category-icon cat-3">
                  <i class="bi bi-plug"></i>
                </div>
                <h6>Home Appliances</h6>
              </div>
            </a>
          </div>

          <div class="col-4 col-md-2">
            <a href="#">
              <div class="category-card">
                <div class="category-icon cat-4">
                  <i class="bi bi-battery-charging"></i>
                </div>
                <h6>EV Accessories</h6>
              </div>
            </a>
          </div>

          <div class="col-4 col-md-2">
            <a href="#">
              <div class="category-card">
                <div class="category-icon cat-5">
                  <i class="bi bi-lightbulb"></i>
                </div>
                <h6>Puja Electronics</h6>
              </div>
            </a>
          </div>

          <div class="col-4 col-md-2">
            <a href="#">
              <div class="category-card">
                <div class="category-icon cat-6">
                  <i class="bi bi-speaker"></i>
                </div>
                <h6>Sound & Lighting</h6>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- PROMOTIONAL BANNERS -->

    <section class="promo-section">
      <div class="container">
        <div class="row g-3">
          <div class="col-md-6">
            <img src="{{ asset('img/ev1.png') }}" />
          </div>

          <div class="col-md-6">
            <img src="{{ asset('img/puja2.png') }}" />
          </div>
        </div>
      </div>
    </section>

    <!-- TRENDING PRODUCTS -->

    <section class="products-section">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-subtitle">OUR BEST PICKS</span>
            <h2>Trending <span>Products</span></h2>
            <p>Discover our most popular products</p>
          </div>

          <a href="#" class="view-all">
            VIEW ALL <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-3 g-lg-4">
          <!-- PRODUCT 1 -->
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('product.details') }}" class="product-link">
              <div class="product-image">
                <span class="discount-tag">20% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                  alt="Wireless Headphones"
                />
              </div>

              <div class="product-info">
                <span class="product-category">AUDIO & ACCESSORIES</span>
                <h6>Premium Wireless Bluetooth Headphones</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(120)</small>
                </div>

                <div class="product-price">
                  <strong>₹1,499</strong>
                  <del>₹1,899</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </a>
          </div>

          <!-- PRODUCT 2 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">15% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                  alt="Smart Watch"
                />
              </div>

              <div class="product-info">
                <span class="product-category">SMART GADGETS</span>
                <h6>Premium Smart Watch with Bluetooth</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(85)</small>
                </div>

                <div class="product-price">
                  <strong>₹2,499</strong>
                  <del>₹2,999</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 3 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">10% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1593941707882-a5bba14938c7?w=500"
                  alt="EV Charger"
                />
              </div>

              <div class="product-info">
                <span class="product-category">EV ACCESSORIES</span>
                <h6>Electric Vehicle Portable Charging Cable</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(45)</small>
                </div>

                <div class="product-price">
                  <strong>₹3,999</strong>
                  <del>₹4,499</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 4 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">25% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500"
                  alt="LED Light"
                />
              </div>

              <div class="product-info">
                <span class="product-category">LIGHTING</span>
                <h6>Decorative LED Festival Lighting</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(78)</small>
                </div>

                <div class="product-price">
                  <strong>₹599</strong>
                  <del>₹799</del>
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

    <section class="offer-cta-section">
      <div class="container">
        <div class="offer-cta-box">
          <div class="offer-bg-circle circle-one"></div>
          <div class="offer-bg-circle circle-two"></div>

          <div class="offer-content">
            <span class="offer-label">
              <i class="bi bi-lightning-charge-fill"></i>
              LIMITED TIME OFFER
            </span>

            <h2>
              Big Deals.<br />
              <span>Bigger Savings!</span>
            </h2>

            <p>
              Upgrade your lifestyle with amazing electronics, smart gadgets, EV
              accessories and more.
            </p>

            <div class="offer-bottom">
              <a href="#" class="offer-shop-btn">
                SHOP NOW
                <i class="bi bi-arrow-right"></i>
              </a>

              <span class="offer-note">
                <i class="bi bi-check-circle-fill"></i>
                Exciting Deals Await!
              </span>
            </div>
          </div>

          <div class="offer-image-area">
            <div class="offer-discount">
              <small>UP TO</small>
              <strong>50%</strong>
              <span>OFF</span>
            </div>

            <img
              src="{{ asset('img/cta.png') }}"
              alt="Electronics Special Offers"
              class="offer-product-img"
            />
          </div>

          <div class="offer-bottom-text">
            <span>SMART DEALS</span>
            <span>BEST PRICES</span>
            <span>GREAT VALUE</span>
          </div>
        </div>
      </div>
    </section>

    <section class="products-section">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-subtitle">EXCLUSIVE SELECTION</span>
            <h2>Featured <span>Products</span></h2>
            <p>Discover top picks from our exclusive collection</p>
          </div>

          <a href="#" class="view-all">
            VIEW ALL <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-3 g-lg-4">
          <!-- PRODUCT 1 -->
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('product.details') }}" class="product-link">
              <div class="product-image">
                <span class="discount-tag">20% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                  alt="Wireless Headphones"
                />
              </div>

              <div class="product-info">
                <span class="product-category">AUDIO & ACCESSORIES</span>
                <h6>Premium Wireless Bluetooth Headphones</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(120)</small>
                </div>

                <div class="product-price">
                  <strong>₹1,499</strong>
                  <del>₹1,899</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </a>
          </div>

          <!-- PRODUCT 2 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">15% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                  alt="Smart Watch"
                />
              </div>

              <div class="product-info">
                <span class="product-category">SMART GADGETS</span>
                <h6>Premium Smart Watch with Bluetooth</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(85)</small>
                </div>

                <div class="product-price">
                  <strong>₹2,499</strong>
                  <del>₹2,999</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 3 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">10% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1593941707882-a5bba14938c7?w=500"
                  alt="EV Charger"
                />
              </div>

              <div class="product-info">
                <span class="product-category">EV ACCESSORIES</span>
                <h6>Electric Vehicle Portable Charging Cable</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(45)</small>
                </div>

                <div class="product-price">
                  <strong>₹3,999</strong>
                  <del>₹4,499</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 4 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">25% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500"
                  alt="LED Light"
                />
              </div>

              <div class="product-info">
                <span class="product-category">LIGHTING</span>
                <h6>Decorative LED Festival Lighting</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(78)</small>
                </div>

                <div class="product-price">
                  <strong>₹599</strong>
                  <del>₹799</del>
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

    <!-- PUJA PRODUCTS -->

    <section class="products-section" style="background: #fffaf4">
      <div class="container">
        <div class="section-heading">
          <h2>Puja <span>Accessories</span></h2>
          <a href="#" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row g-3">
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <img
                  src="https://i.pinimg.com/736x/03/45/7f/03457f740a171a468012559d841c722d.jpg"
                  alt="Puja LED"
                />
              </div>
              <div class="product-info">
                <h6>Decorative Diya</h6>
                <div class="rating">★★★★★</div>
                <div class="mt-2"><span class="price">₹299</span></div>
                <button class="add-cart" onclick="addCart()">
                  ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <img
                  src="https://i.pinimg.com/736x/da/c6/21/dac6212c225662c3d37423fe0bcbf5ac.jpg"
                  alt="Decorative Light"
                />
              </div>
              <div class="product-info">
                <h6>LED Mandir Decorative Lights</h6>
                <div class="rating">★★★★★</div>
                <div class="mt-2"><span class="price">₹499</span></div>
                <button class="add-cart" onclick="addCart()">
                  ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <img
                  src="https://i.pinimg.com/736x/fe/65/8b/fe658bfbcd4dd2939606ed8996f20131.jpg"
                  alt="Festival Lights"
                />
              </div>
              <div class="product-info">
                <h6>Chanting Box Player for Prayer Mantra</h6>
                <div class="rating">★★★★★</div>
                <div class="mt-2"><span class="price">₹399</span></div>
                <button class="add-cart" onclick="addCart()">
                  ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <img
                  src="https://i.pinimg.com/1200x/06/a1/fd/06a1fda83b90b9b3df0f6e4c95a2f9f9.jpg"
                  alt="Decorative Lights"
                />
              </div>
              <div class="product-info">
                <h6>
                  Wooden Dhoop Burner with Pyramid Lid, Handmade Incense Holder
                </h6>
                <div class="rating">★★★★★</div>
                <div class="mt-2"><span class="price">₹699</span></div>
                <button class="add-cart" onclick="addCart()">
                  ADD TO CART
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="products-section">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-subtitle">FRESH PICKS JUST FOR YOU</span>
            <h2>New <span>Arrivals</span></h2>
            <p>Explore the latest products across all categories</p>
          </div>

          <a href="#" class="view-all">
            VIEW ALL <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-3 g-lg-4">
          <!-- PRODUCT 1 -->
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('product.details') }}" class="product-link">
              <div class="product-image">
                <span class="discount-tag">20% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                  alt="Wireless Headphones"
                />
              </div>

              <div class="product-info">
                <span class="product-category">AUDIO & ACCESSORIES</span>
                <h6>Premium Wireless Bluetooth Headphones</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(120)</small>
                </div>

                <div class="product-price">
                  <strong>₹1,499</strong>
                  <del>₹1,899</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </a>
          </div>

          <!-- PRODUCT 2 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">15% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500"
                  alt="Smart Watch"
                />
              </div>

              <div class="product-info">
                <span class="product-category">SMART GADGETS</span>
                <h6>Premium Smart Watch with Bluetooth</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(85)</small>
                </div>

                <div class="product-price">
                  <strong>₹2,499</strong>
                  <del>₹2,999</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 3 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">10% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1593941707882-a5bba14938c7?w=500"
                  alt="EV Charger"
                />
              </div>

              <div class="product-info">
                <span class="product-category">EV ACCESSORIES</span>
                <h6>Electric Vehicle Portable Charging Cable</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(45)</small>
                </div>

                <div class="product-price">
                  <strong>₹3,999</strong>
                  <del>₹4,499</del>
                </div>

                <button class="add-cart" onclick="addCart()">
                  <i class="bi bi-cart-plus"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

          <!-- PRODUCT 4 -->
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
              <div class="product-image">
                <span class="discount-tag">25% OFF</span>
                <button class="wishlist" aria-label="Add to wishlist">
                  <i class="bi bi-heart"></i>
                </button>
                <img
                  src="https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500"
                  alt="LED Light"
                />
              </div>

              <div class="product-info">
                <span class="product-category">LIGHTING</span>
                <h6>Decorative LED Festival Lighting</h6>

                <div class="rating">
                  <span>★★★★★</span>
                  <small>(78)</small>
                </div>

                <div class="product-price">
                  <strong>₹599</strong>
                  <del>₹799</del>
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

    <!-- SERVICES -->

    <section class="benefits-section">
      <div class="container">
        <div class="row g-3">
          <div class="col-6 col-lg-3">
            <div class="benefit-card">
              <div class="benefit-icon delivery-icon">
                <i class="bi bi-truck"></i>
              </div>
              <div class="benefit-info">
                <h6>Fast Delivery</h6>
                <p>Quick & safe doorstep delivery</p>
              </div>
            </div>
          </div>

          <div class="col-6 col-lg-3">
            <div class="benefit-card">
              <div class="benefit-icon payment-icon">
                <i class="bi bi-shield-lock"></i>
              </div>
              <div class="benefit-info">
                <h6>Secure Shopping</h6>
                <p>Safe & trusted payments</p>
              </div>
            </div>
          </div>

          <div class="col-6 col-lg-3">
            <div class="benefit-card">
              <div class="benefit-icon return-icon">
                <i class="bi bi-arrow-left-right"></i>
              </div>
              <div class="benefit-info">
                <h6>Easy Returns</h6>
                <p>Simple return experience</p>
              </div>
            </div>
          </div>

          <div class="col-6 col-lg-3">
            <div class="benefit-card">
              <div class="benefit-icon support-icon">
                <i class="bi bi-headset"></i>
              </div>
              <div class="benefit-info">
                <h6>24/7 Support</h6>
                <p>Always here to help you</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
