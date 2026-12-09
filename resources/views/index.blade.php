@extends('layouts.app')

@section('title', 'DivyaMart - Electronics & Puja Store')

@section('content')
<!-- HERO -->

    @if ($homeBanners->isNotEmpty())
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
                @foreach ($homeBanners as $index => $banner)
                  <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
              </div>

              <div class="carousel-inner">
                @foreach ($homeBanners as $banner)
                  <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <a href="{{ $banner->link_url }}" class="hero-banner-link" aria-label="{{ $banner->title }}">
                      <div class="hero-main"style="background-image: url('{{ asset('storage/' . $banner->image_path) }}')" aria-hidden="true"></div>
                    </a>
                  </div>
                @endforeach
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
    @endif

    <!-- CATEGORY -->

    @if ($categories->isNotEmpty())
    <section class="category-section">
      <div class="container">
        <div class="section-heading">
          <h2>Shop By <span>Category</span></h2>
          <a href="{{ route('categories') }}" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row g-1 g-md-3">
          @foreach ($categories as $category)
            <div class="col-2 col-md-2">
              <a href="{{ route('categories', ['category' => $category->id]) }}" class="category-link">
                <div class="category-card">
                  @if ($category->image_path)
                    <img
                      class="category-image"
                      src="{{ asset('storage/' . $category->image_path) }}"
                      alt=""
                      loading="lazy"
                      decoding="async"
                    />
                  @else
                    <div class="category-image-placeholder" aria-hidden="true"></div>
                  @endif
                  <h6>{{ $category->name }}</h6>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif
    <!-- PUJA PRODUCTS -->

    <section class="products-section" style="background: #fffaf4">
      <div class="container">
        <div class="section-heading">
          <h2>Puja <span>Accessories</span></h2>
          <a href="{{ route('products.puja') }}" class="view-all">VIEW ALL →</a>
        </div>

        <div class="row g-3">
          @forelse ($pujaProducts as $product)
            @include('products._home-card', ['product' => $product])
          @empty
            <div class="col-12"><p class="mb-0">No published Puja products yet.</p></div>
          @endforelse
        </div>
      </div>
    </section>
    <!-- PROMOTIONAL BANNERS -->

    @if ($tilePromotions->isNotEmpty())
    <section class="promo-section">
      <div class="container">
        <div class="row g-3 promo-slider" role="region" aria-label="Promotional banners" tabindex="0">
          @foreach ($tilePromotions as $promotion)
            <div class="col-md-6 promo-slide">
              @if ($promotion->link_url)
                <a href="{{ $promotion->link_url }}">
                  <img src="{{ $promotion->imageUrl() }}" alt="{{ $promotion->title }}" />
                </a>
              @else
                <img src="{{ $promotion->imageUrl() }}" alt="{{ $promotion->title }}" />
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif

    <!-- TRENDING PRODUCTS -->

    <section class="products-section">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-subtitle">OUR BEST PICKS</span>
            <h2>Trending <span>Products</span></h2>
            <p>Discover our most popular products</p>
          </div>

          <a href="{{ route('products') }}" class="view-all">
            VIEW ALL <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-3 g-lg-4">
          @forelse ($publishedProducts as $product)
            @include('products._home-card', ['product' => $product])
          @empty
            <div class="col-12"><p class="mb-0">No published products yet.</p></div>
          @endforelse
        </div>
      </div>
    </section>

    @foreach ($calloutPromotions as $promotion)
    <section class="offer-cta-section">
      <div class="container">
        <div class="offer-cta-box">
          <div class="offer-bg-circle circle-one"></div>
          <div class="offer-bg-circle circle-two"></div>

          <div class="offer-content">
            @if ($promotion->label)
            <span class="offer-label">
              <i class="bi bi-lightning-charge-fill"></i>
              {{ $promotion->label }}
            </span>
            @endif

            <h2>
              {{ $promotion->title }}
              @if ($promotion->highlighted_text)<br /><span>{{ $promotion->highlighted_text }}</span>@endif
            </h2>

            @if ($promotion->description)<p>{{ $promotion->description }}</p>@endif

            <div class="offer-bottom">
              @if ($promotion->button_text && $promotion->link_url)
                <a href="{{ $promotion->link_url }}" class="offer-shop-btn">
                  {{ $promotion->button_text }}
                  <i class="bi bi-arrow-right"></i>
                </a>
              @endif

              @if ($promotion->supporting_text)
                <span class="offer-note">
                  <i class="bi bi-check-circle-fill"></i>
                  {{ $promotion->supporting_text }}
                </span>
              @endif
            </div>
          </div>

          <div class="offer-image-area">
            @if ($promotion->discount_percentage !== null)
              <div class="offer-discount">
                <small>UP TO</small>
                <strong>{{ $promotion->discount_percentage }}%</strong>
                <span>OFF</span>
              </div>
            @endif

            <img
              src="{{ $promotion->imageUrl() }}"
              alt="{{ $promotion->title }}"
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
    @endforeach

    <section class="products-section">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-subtitle">EXCLUSIVE SELECTION</span>
            <h2>Featured <span>Products</span></h2>
            <p>Discover top picks from our exclusive collection</p>
          </div>

          <a href="{{ route('products') }}" class="view-all">
            VIEW ALL <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-3 g-lg-4">
          @forelse ($publishedProducts as $product)
            @include('products._home-card', ['product' => $product])
          @empty
            <div class="col-12"><p class="mb-0">No published products yet.</p></div>
          @endforelse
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

          <a href="{{ route('products') }}" class="view-all">
            VIEW ALL <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <div class="row g-3 g-lg-4">
          @forelse ($publishedProducts as $product)
            @include('products._home-card', ['product' => $product])
          @empty
            <div class="col-12"><p class="mb-0">No published products yet.</p></div>
          @endforelse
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
