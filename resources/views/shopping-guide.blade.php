@extends('layouts.app')

@section('title', 'Shopping Guide | DivyaMart')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="mx-auto" style="max-width: 860px;">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Shopping Guide</li>
        </ol>
      </nav>
      <h1 class="mb-3">Shopping Guide</h1>
      <p class="lead mb-5">A few simple steps to find what you need and place an order with DivyaMart.</p>

      <div class="mb-4">
        <h2 class="h4">1. Browse products</h2>
        <p>Explore our categories or use the product listings to find electronics, EV accessories, and puja products. Open a product to review its description, options, and price before buying.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">2. Add items to your cart</h2>
        <p>Select the product you want and add it to your cart. Review your items and quantities before continuing to checkout.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">3. Complete checkout</h2>
        <p>Enter your delivery details, review the order total, and follow the available checkout instructions to submit your order.</p>
      </div>
      <div>
        <h2 class="h4">4. Need help?</h2>
        <p class="mb-0">For questions about an order or product, <a href="{{ route('contact') }}">contact our support team</a>.</p>
      </div>
    </div>
  </div>
</section>
@endsection
