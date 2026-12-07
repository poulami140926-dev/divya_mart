@extends('layouts.app')

@section('title', $product->name.' | DivyaMart')

@section('content')
<main class="container py-4 py-lg-5">
  <a href="{{ route('products') }}" class="small fw-semibold text-decoration-none text-secondary">← Back to products</a>
  <div class="row g-4 g-lg-5 mt-1">
    <div class="col-lg-6">
      <div class="rounded-4 border bg-white p-3">
        <img src="{{ Storage::disk('public')->url($product->image_path) }}" alt="{{ $product->name }}" class="w-100 rounded-3 object-fit-contain" style="max-height: 540px;">
      </div>
      @if ($product->gallery_images)
        <div class="d-flex flex-wrap gap-2 mt-3">
          @foreach ($product->gallery_images as $galleryImage)
            <img src="{{ Storage::disk('public')->url($galleryImage) }}" alt="{{ $product->name }} additional view" class="rounded-3 border object-fit-cover" style="width: 84px; height: 84px;">
          @endforeach
        </div>
      @endif
    </div>
    <div class="col-lg-6">
      <p class="small fw-semibold text-uppercase text-secondary mb-2">{{ $product->category->name }}@if ($product->brand) · {{ $product->brand }}@endif</p>
      <h1 class="h2 fw-bold">{{ $product->name }}</h1>
      @if ($product->short_description)<p class="lead fs-6 text-secondary">{{ $product->short_description }}</p>@endif
      <div class="d-flex align-items-baseline gap-2 my-3">
        <span class="h3 fw-bold mb-0">₹{{ number_format((float) $product->price, 2) }}</span>
        @if ($product->mrp > $product->price)
          <del class="text-secondary">₹{{ number_format((float) $product->mrp, 2) }}</del>
        @endif
      </div>
      <p class="small text-secondary">GST {{ number_format((float) $product->gst_rate, 2) }}% · {{ $product->available_stock > 0 ? 'In stock' : 'Currently out of stock' }}</p>
      @if ($product->variants->where('is_active', true)->isNotEmpty())
        <section class="my-4">
          <h2 class="h6 fw-semibold">Available variants</h2>
          <div class="d-flex flex-wrap gap-2">
            @foreach ($product->variants->where('is_active', true) as $variant)
              <span class="d-inline-flex align-items-center gap-2 rounded-pill border bg-white px-3 py-2 text-dark">
                @if ($variant->image_path)
                  <img src="{{ Storage::disk('public')->url($variant->image_path) }}" alt="" class="rounded-circle object-fit-cover" style="width: 28px; height: 28px;">
                @endif
                <span>{{ collect($variant->attributes)->values()->filter()->join(' · ') }}
                  @if ($variant->price) · ₹{{ number_format((float) $variant->price, 2) }}@endif
                </span>
              </span>
            @endforeach
          </div>
        </section>
      @endif
      <div class="border-top pt-4 mt-4">
        <h2 class="h5">Product details</h2>
        <p class="text-secondary" style="white-space: pre-line;">{{ $product->description }}</p>
      </div>
      @if ($product->return_eligible)
        <p class="small text-secondary">Eligible for return within {{ $product->return_period_days ?? 0 }} days.</p>
      @else
        <p class="small text-secondary">This product is not eligible for return.</p>
      @endif
      <div class="mt-4 rounded-3 bg-light p-3 small text-secondary">
        <p class="mb-1">{{ $product->free_shipping ? 'Free shipping eligible' : 'Shipping charge: ₹'.number_format((float) $product->shipping_charge, 2) }}</p>
        @if ($product->delivery_restrictions)<p class="mb-0">Delivery notes: {{ $product->delivery_restrictions }}</p>@endif
      </div>
    </div>
  </div>
</main>
@endsection
