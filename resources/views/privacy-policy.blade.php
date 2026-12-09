@extends('layouts.app')

@section('title', 'Privacy Policy | DivyaMart')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="mx-auto" style="max-width: 860px;">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
        </ol>
      </nav>
      <h1 class="mb-3">Privacy Policy</h1>
      <p class="lead mb-5">This page explains how information you provide to DivyaMart is used when you shop with us.</p>

      <div class="mb-4">
        <h2 class="h4">Information you provide</h2>
        <p>When you create an account, place an order, or contact us, you may provide details such as your name, contact information, delivery address, and order information.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">How information is used</h2>
        <p>We use the information you provide to support your account, process and deliver orders, respond to enquiries, and maintain our services.</p>
      </div>
      <div class="mb-4">
        <h2 class="h4">Sharing and safeguarding information</h2>
        <p>Information may be shared with service providers when needed to support a transaction or deliver a service. We take reasonable steps to protect information, but no online service can guarantee absolute security.</p>
      </div>
      <div>
        <h2 class="h4">Questions</h2>
        <p class="mb-0">For questions about this policy or your information, please <a href="{{ route('contact') }}">contact us</a>.</p>
      </div>
    </div>
  </div>
</section>
@endsection
