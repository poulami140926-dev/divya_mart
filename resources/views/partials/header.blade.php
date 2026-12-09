    <!-- TOP BAR -->

    <div class="top-bar">
      <div class="container d-flex justify-content-between">
        <div>
          <i class="bi bi-truck"></i>
          Free Delivery on Orders Above ₹999
        </div>
        <div class="top-right">
          <a href="{{ route('about') }}">About Us</a>
          <a href="{{ route('contact') }}">Contact</a>
          <a href="{{ route('track') }}">Track Order</a>
        </div>
      </div>
    </div>

    <!-- HEADER -->

    <header class="main-header">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-7 col-md-3">
            <a href="{{ route('home') }}" class="logo">
              <img src="{{ asset('img/logo.png') }}" alt="DivyaMart Logo" />
            </a>
          </div>

          <div class="col-md-6 d-none d-md-block">
            <div class="search-box">
              <input
                type="text"
                placeholder="Search electronics, EV, Puja accessories..."
              />
              <button><i class="bi bi-search"></i></button>
            </div>
          </div>

          <div class="col-5 col-md-3">
            <div class="header-action">
              @if (auth()->guard('web')->check())
                <a href="{{ route('account') }}" class="header-account-action">
                  <i class="bi bi-person-circle"></i>
                  <small>{{ auth()->guard('web')->user()->name }}</small>
                </a>
              @else
                <a href="{{ route('login') }}" class="header-account-action">
                  <i class="bi bi-person-circle"></i>
                  <small>Account</small>
                </a>
              @endif

              <a href="{{ route('wishlist') }}" aria-label="Wishlist">
                <i class="bi bi-heart"></i>
                <small>Wishlist</small>
              </a>

              <a href="{{ route('cart') }}" class="header-cart-action">
                <i class="bi bi-cart3"></i>
                <span class="cart-count" id="cartCount">0</span>
                <small>Cart</small>
              </a>
              <button
                class="mobile-menu-toggle d-md-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainMenu"
                aria-controls="mainMenu"
                aria-expanded="false"
                aria-label="Toggle navigation menu"
              >
                <i class="bi bi-list" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <div class="col-12 d-md-none search-mobile">
            <div class="search-box">
              <input type="text" placeholder="Search products..." />
              <button><i class="bi bi-search"></i></button>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- NAVIGATION -->

    <nav class="navbar navbar-expand-lg ecommerce-nav">
      <div class="container">
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#mainMenu"
          aria-controls="mainMenu"
          aria-expanded="false"
          aria-label="Toggle navigation menu"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
          <ul class="navbar-nav mx-auto align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                <i class="bi bi-house-door"></i>
                Home
              </a>
            </li>

            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle {{ request()->routeIs('products', 'product.details') ? 'active' : '' }}"
                href="#"
                data-bs-toggle="dropdown"
              >
                <i class="bi bi-grid"></i>
                Products
              </a>

              <ul class="dropdown-menu">
                <li>
                  <a class="dropdown-item" href="{{ route('products') }}">All Products</a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('products') }}">New Arrivals</a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('products') }}">Best Sellers</a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('products') }}"
                    >Featured Products</a
                  >
                </li>
              </ul>
            </li>

            @foreach ($navCategories as $navCategory)
              @php($isCurrentCategory = request()->routeIs('categories') && (string) request('category') === (string) $navCategory->id)
              @if ($navCategory->children->isNotEmpty())
                <li class="nav-item dropdown">
                  <a
                    class="nav-link dropdown-toggle {{ $isCurrentCategory ? 'active' : '' }}"
                    href="{{ route('categories', ['category' => $navCategory->id]) }}"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                  >
                    <i class="bi bi-tag"></i>
                    {{ $navCategory->name }}
                  </a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('categories', ['category' => $navCategory->id]) }}">All {{ $navCategory->name }}</a></li>
                    @foreach ($navCategory->children as $subcategory)
                      <li><a class="dropdown-item" href="{{ route('categories', ['category' => $navCategory->id]) }}">{{ $subcategory->name }}</a></li>
                    @endforeach
                  </ul>
                </li>
              @else
                <li class="nav-item">
                  <a
                    class="nav-link {{ $isCurrentCategory ? 'active' : '' }}"
                    href="{{ route('categories', ['category' => $navCategory->id]) }}"
                    @if ($isCurrentCategory) aria-current="page" @endif
                  >
                    <i class="bi bi-tag"></i>
                    {{ $navCategory->name }}
                  </a>
                </li>
              @endif
            @endforeach

            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('categories') ? 'active' : '' }}" href="{{ route('categories') }}">
                <i class="bi bi-gem"></i>
                Others
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
