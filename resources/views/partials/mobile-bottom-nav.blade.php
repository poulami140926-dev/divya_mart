<nav class="mobile-bottom-nav" aria-label="Mobile navigation">
  <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>
    <i class="bi bi-house-door" aria-hidden="true"></i>
    <span>Home</span>
  </a>
  <a href="{{ auth()->guard('web')->check() ? route('account') : route('login') }}" @if (request()->routeIs('login', 'account')) aria-current="page" @endif>
    <i class="bi bi-person-circle" aria-hidden="true"></i>
    <span>Profile</span>
  </a>
  
  <a href="{{ route('categories') }}" @if (request()->routeIs('categories')) aria-current="page" @endif>
    <i class="bi bi-grid" aria-hidden="true"></i>
    <span>Categories</span>
  </a>
  <a href="{{ route('track') }}" @if (request()->routeIs('track')) aria-current="page" @endif>
    <i class="bi bi-box-seam" aria-hidden="true"></i>
    <span>Orders</span>
  </a>
  <a href="{{ route('cart') }}" @if (request()->routeIs('cart')) aria-current="page" @endif>
    <span class="mobile-bottom-nav-icon">
      <i class="bi bi-cart3" aria-hidden="true"></i>
      <span class="cart-count" id="mobileCartCount">0</span>
    </span>
    <span>Cart</span>
  </a>
</nav>
