@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<!-- ASTROLOGY BANNER -->
    <section class="astro-banner">
      <div class="container">
        <div class="astro-banner-inner">
          <div class="astro-banner-content">
            <span class="astro-tag">
              <i class="bi bi-stars"></i>
              DIVYAMART SPIRITUAL COLLECTION
            </span>

            <h1>Discover The World Of <span>Astrology</span></h1>

            <p>
              Explore gemstones, Rudraksha, Yantra, spiritual accessories and
              more.
            </p>

            <div class="astro-breadcrumb">
              <a href="{{ route('home') }}">Home</a>
              <i class="bi bi-chevron-right"></i>
              <a href="{{ route('products') }}">Products</a>
              <i class="bi bi-chevron-right"></i>
              <span>Astrology</span>
            </div>
          </div>

          <div class="astro-banner-image">
            <img src="{{ asset('img/astrology-banner.png') }}" alt="Astrology Collection" />
          </div>
        </div>
      </div>
    </section>

    <!-- ASTROLOGY CATEGORY SHORTCUTS -->
    <section class="astro-category-section">
      <div class="container">
        <div class="astro-category-heading">
          <span>EXPLORE COLLECTION</span>
          <h2>Shop By Category</h2>
        </div>

        <div class="row g-3">
          <div class="col-6 col-md-3">
            <a href="#astroProducts" class="astro-category-box">
              <div class="astro-category-icon">
                <i class="bi bi-gem"></i>
              </div>
              <h6>Gemstones</h6>
            </a>
          </div>

          <div class="col-6 col-md-3">
            <a href="#astroProducts" class="astro-category-box">
              <div class="astro-category-icon">
                <i class="bi bi-stars"></i>
              </div>
              <h6>Rudraksha</h6>
            </a>
          </div>

          <div class="col-6 col-md-3">
            <a href="#astroProducts" class="astro-category-box">
              <div class="astro-category-icon">
                <i class="bi bi-brightness-high"></i>
              </div>
              <h6>Yantra</h6>
            </a>
          </div>

          <div class="col-6 col-md-3">
            <a href="#astroProducts" class="astro-category-box">
              <div class="astro-category-icon">
                <i class="bi bi-moon-stars"></i>
              </div>
              <h6>Spiritual Items</h6>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ASTROLOGY PRODUCTS -->
    <section class="astro-products-section" id="astroProducts">
      <div class="container">
        <div class="astro-products-heading">
          <div>
            <span>OUR COLLECTION</span>
            <h2>Astrology Products</h2>
            <p>Explore our spiritual and astrology collection.</p>
          </div>

          <div class="astro-search">
            <i class="bi bi-search"></i>
            <input
              type="text"
              id="astroSearch"
              placeholder="Search astrology products..."
            />
          </div>
        </div>

        <div class="row g-4">
          <!-- SIDEBAR -->
          <div class="col-lg-3">
            <div class="astro-filter-card">
              <div class="astro-filter-title">
                <h5><i class="bi bi-funnel"></i> Filter Products</h5>
                <button type="button" id="astroClear">Clear</button>
              </div>

              <div class="astro-filter-group">
                <h6>Categories</h6>

                <label>
                  <input
                    type="checkbox"
                    class="astro-category-filter"
                    value="gemstone"
                  />
                  Gemstones
                </label>

                <label>
                  <input
                    type="checkbox"
                    class="astro-category-filter"
                    value="rudraksha"
                  />
                  Rudraksha
                </label>

                <label>
                  <input
                    type="checkbox"
                    class="astro-category-filter"
                    value="yantra"
                  />
                  Yantra
                </label>

                <label>
                  <input
                    type="checkbox"
                    class="astro-category-filter"
                    value="crystal"
                  />
                  Crystal Products
                </label>

                <label>
                  <input
                    type="checkbox"
                    class="astro-category-filter"
                    value="bracelet"
                  />
                  Bracelets
                </label>
              </div>

              <div class="astro-filter-group">
                <h6>Price Range</h6>

                <div class="astro-price-inputs">
                  <input
                    type="number"
                    id="astroMinPrice"
                    placeholder="Min ₹"
                    min="0"
                  />

                  <input
                    type="number"
                    id="astroMaxPrice"
                    placeholder="Max ₹"
                    min="0"
                  />
                </div>
              </div>

              <button type="button" class="astro-apply-btn" id="astroApply">
                APPLY FILTERS
              </button>
            </div>
          </div>

          <!-- PRODUCT GRID -->
          <div class="col-lg-9">
            <div class="astro-toolbar">
              <p id="astroCount">Showing all products</p>

              <select id="astroSort">
                <option value="default">Featured</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
                <option value="name">Name: A to Z</option>
              </select>
            </div>

            <div class="row g-3" id="astroProductGrid">
              <!-- PRODUCT 1 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="gemstone"
                data-price="4999"
                data-name="pukhraj yellow sapphire ring"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">25% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/pukhraj.png') }}" alt="Pukhraj Ring" />
                  </div>
                  <div class="astro-product-info">
                    <span>GEMSTONE</span>
                    <h6>Pukhraj Yellow Sapphire Ring</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.8
                      <small>(98)</small>
                    </div>
                    <div class="astro-price">₹4,999 <del>₹6,659</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 2 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="rudraksha"
                data-price="799"
                data-name="rudraksha mala 108 beads"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">15% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/rudraksha.png') }}" alt="Rudraksha Mala" />
                  </div>
                  <div class="astro-product-info">
                    <span>RUDRAKSHA</span>
                    <h6>Rudraksha Mala 108 Beads</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.7
                      <small>(267)</small>
                    </div>
                    <div class="astro-price">₹799 <del>₹949</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 3 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="crystal"
                data-price="899"
                data-name="amethyst crystal pyramid"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">10% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/amethyst.png') }}" alt="Amethyst Pyramid" />
                  </div>
                  <div class="astro-product-info">
                    <span>CRYSTAL</span>
                    <h6>Amethyst Crystal Pyramid</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.6
                      <small>(113)</small>
                    </div>
                    <div class="astro-price">₹899 <del>₹999</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 4 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="yantra"
                data-price="599"
                data-name="shree yantra"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">12% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/shree-yantra.png') }}" alt="Shree Yantra" />
                  </div>
                  <div class="astro-product-info">
                    <span>YANTRA</span>
                    <h6>Shree Yantra Brass Plate</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.5
                      <small>(76)</small>
                    </div>
                    <div class="astro-price">₹599 <del>₹679</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 5 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="bracelet"
                data-price="399"
                data-name="seven chakra bracelet"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">20% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/bracelet.png') }}" alt="Chakra Bracelet" />
                  </div>
                  <div class="astro-product-info">
                    <span>BRACELET</span>
                    <h6>Seven Chakra Bracelet</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.5
                      <small>(85)</small>
                    </div>
                    <div class="astro-price">₹399 <del>₹499</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 6 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="gemstone"
                data-price="1299"
                data-name="red coral gemstone"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">15% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/red-coral.png') }}" alt="Red Coral" />
                  </div>
                  <div class="astro-product-info">
                    <span>GEMSTONE</span>
                    <h6>Red Coral Gemstone</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.6
                      <small>(64)</small>
                    </div>
                    <div class="astro-price">₹1,299 <del>₹1,529</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 7 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="crystal"
                data-price="749"
                data-name="clear quartz crystal"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">10% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img src="{{ asset('img/astro/quartz.png') }}" alt="Quartz Crystal" />
                  </div>
                  <div class="astro-product-info">
                    <span>CRYSTAL</span>
                    <h6>Clear Quartz Crystal Set</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.4
                      <small>(52)</small>
                    </div>
                    <div class="astro-price">₹749 <del>₹829</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>

              <!-- PRODUCT 8 -->
              <div
                class="col-xl-3 col-md-4 col-6 astro-product-item"
                data-category="rudraksha"
                data-price="599"
                data-name="rudraksha bracelet"
              >
                <div class="astro-product-card">
                  <div class="astro-product-image">
                    <span class="astro-discount">15% OFF</span>
                    <button class="astro-wishlist" type="button">
                      <i class="bi bi-heart"></i>
                    </button>
                    <img
                      src="{{ asset('img/astro/rudraksha-bracelet.png') }}"
                      alt="Rudraksha Bracelet"
                    />
                  </div>
                  <div class="astro-product-info">
                    <span>RUDRAKSHA</span>
                    <h6>Natural Rudraksha Bracelet</h6>
                    <div class="astro-rating">
                      <i class="bi bi-star-fill"></i> 4.7
                      <small>(91)</small>
                    </div>
                    <div class="astro-price">₹599 <del>₹699</del></div>
                    <button class="astro-cart-btn" type="button">
                      <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div
              class="astro-no-products"
              id="astroNoProducts"
              style="display: none"
            >
              <i class="bi bi-search"></i>
              <h5>No Products Found</h5>
              <p>Try another search or filter.</p>
            </div>

            <div class="astro-pagination">
              <button type="button" disabled>Previous</button>
              <button type="button" class="active">1</button>
              <button type="button">2</button>
              <button type="button">3</button>
              <button type="button">Next</button>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
