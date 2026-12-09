@extends('layouts.app')

@section('title', 'Terms & Conditions | DivyaMart')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="mx-auto" style="max-width: 860px;">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Terms & Conditions</li>
        </ol>
      </nav>
      <h1 class="mb-3">Terms & Conditions</h1>
      <p class="lead mb-5">These terms apply when you access or shop on the DivyaMart website.</p>

      <div class="mb-4">
        <h2 class="h4">Using the website</h2>
        <p>Please provide accurate information when placing an order or creating an account, and use the website in a lawful manner. You are responsible for keeping your account credentials secure.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">Products and orders</h2>
        <p>Product details, prices, and availability are shown on the website and may change. Submitting an order is a request to purchase; we will communicate if we cannot fulfil it.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">Returns and refunds</h2>
        <p>Return and refund requests are handled according to our <a href="{{ route('return-refund') }}">Return & Refund information</a> and any applicable product conditions.</p>
      </div>
      <div>
        <h2 class="h4">Contact</h2>
        <p class="mb-0">If you have questions about these terms, please <a href="{{ route('contact') }}">contact us</a>.</p>
      </div>
    </div>
  </div>
</section>
@endsection
