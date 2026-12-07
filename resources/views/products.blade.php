@extends('layouts.app')

@section('title', 'Shop products | DivyaMart')

@section('content')
<section class="all-products-section">
  <div class="container">
    <div class="all-products-heading">
      <div>
        <span>DISCOVER OUR COLLECTION</span>
        <h2>Explore <strong>All Products</strong></h2>
        <p>Discover products reviewed and published by DivyaMart.</p>
      </div>
    </div>

    <nav class="all-category-links" aria-label="Product categories">
      <a href="{{ route('products') }}" class="{{ request()->routeIs('products') ? 'active' : '' }}">All Products</a>
      @foreach ($categories as $category)
        <a href="{{ route('categories', ['category' => $category->id]) }}">{{ $category->name }}</a>
      @endforeach
    </nav>

    <div class="all-products-toolbar">
      <p>Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> published products</p>
    </div>

    @if ($products->isEmpty())
      <div class="rounded-3 border bg-white px-4 py-5 text-center">
        <h2 class="h5">No published products yet</h2>
        <p class="mb-0 text-muted">New vendor products appear here after admin review.</p>
      </div>
    @else
      <div class="row g-3 g-md-4">
        @foreach ($products as $product)
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('product.details', ['slug' => $product->slug]) }}" class="product-link text-decoration-none">
              <article class="all-product-card h-100">
                <div class="all-product-image">
                  @if ($product->mrp > $product->price)
                    <span class="all-discount">{{ round((1 - (float) $product->price / (float) $product->mrp) * 100) }}% OFF</span>
                  @endif
                  <img src="{{ Storage::disk('public')->url($product->thumbnail_path ?: $product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                </div>
                <div class="all-product-info">
                  <span class="all-product-category">{{ $product->brand ?: $product->category->name }}</span>
                  <h2 class="h6">{{ $product->name }}</h2>
                  <div class="all-price">₹{{ number_format((float) $product->price, 2) }}
                    @if ($product->mrp > $product->price)<del>₹{{ number_format((float) $product->mrp, 2) }}</del>@endif
                  </div>
                  @if ($product->available_stock > 0)
                    <span class="small text-success">In stock</span>
                  @else
                    <span class="small text-danger">Out of stock</span>
                  @endif
                </div>
              </article>
            </a>
          </div>
        @endforeach
      </div>
      <div class="mt-4">{{ $products->links() }}</div>
    @endif
  </div>
</section>
@endsection
