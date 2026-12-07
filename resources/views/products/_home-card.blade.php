<div class="col-6 col-md-4 col-lg-3">
  <article class="product-card">
    <a href="{{ route('product.details', ['slug' => $product->slug]) }}" class="product-link text-decoration-none">
      <div class="product-image">
        @if ($product->mrp > $product->price)
          <span class="discount-tag">{{ round((1 - (float) $product->price / (float) $product->mrp) * 100) }}% OFF</span>
        @endif
        <img
          src="{{ Storage::disk('public')->url($product->thumbnail_path ?: $product->image_path) }}"
          alt="{{ $product->name }}"
          loading="lazy"
        />
      </div>
      <div class="product-info">
        <span class="product-category">{{ $product->brand ?: $product->category->name }}</span>
        <h6>{{ $product->name }}</h6>
        <div class="product-price">
          <strong>₹{{ number_format((float) $product->price, 2) }}</strong>
          @if ($product->mrp > $product->price)
            <del>₹{{ number_format((float) $product->mrp, 2) }}</del>
          @endif
        </div>
      </div>
    </a>
  </article>
</div>
