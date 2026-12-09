@extends('layouts.app')

@section('title', 'Return & Refund | DivyaMart')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="mx-auto" style="max-width: 860px;">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Return & Refund</li>
        </ol>
      </nav>
      <h1 class="mb-3">Return & Refund</h1>
      <p class="lead mb-5">We’re here to help if something isn’t right with your order.</p>

      <div class="mb-4">
        <h2 class="h4">Requesting a return</h2>
        <p>Contact us with your order details and a description of the issue. Return eligibility and any applicable conditions can vary by product, so please check with our support team before sending an item back.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">Preparing your item</h2>
        <p>Keep the product, its packaging, and any included accessories together while your request is reviewed. Our team will share the next steps if the return is approved.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">Refunds</h2>
        <p>Approved refunds are processed after the returned item is received and reviewed. The time it takes for the funds to appear may depend on your original payment method or payment provider.</p>
      </div>
      <p class="mb-0">To start a request, <a href="{{ route('contact') }}">contact our support team</a> and include your order number.</p>
    </div>
  </div>
</section>
@endsection
