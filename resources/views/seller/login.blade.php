@extends('layouts.app')

@section('title', 'Seller Sign In | DivyaMart')

@section('content')
<main class="container py-5">
  <section class="mx-auto my-3" style="max-width: 480px;">
    <div class="rounded-4 border bg-white p-4 shadow-sm p-sm-5">
      <div class="mb-4 text-center">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning-emphasis" style="width: 56px; height: 56px;">
          <i class="bi bi-shop fs-4"></i>
        </div>
        <h1 class="h3 fw-bold">Seller sign in</h1>
        <p class="mb-0 text-muted">Sign in to manage your DivyaMart store.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('seller.login.store') }}" class="vstack gap-3">
        @csrf
        <div>
          <label for="sellerEmail" class="form-label fw-semibold">Email address</label>
          <input
            id="sellerEmail"
            name="email"
            type="email"
            value="{{ old('email') }}"
            autocomplete="username"
            required
            autofocus
            class="form-control @error('email') is-invalid @enderror"
            placeholder="you@example.com"
          />
        </div>
        <div>
          <label for="sellerPassword" class="form-label fw-semibold">Password</label>
          <input
            id="sellerPassword"
            name="password"
            type="password"
            autocomplete="current-password"
            required
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Enter your password"
          />
        </div>
        <div class="form-check">
          <input id="rememberSeller" name="remember" type="checkbox" value="1" class="form-check-input" @checked(old('remember')) />
          <label for="rememberSeller" class="form-check-label text-muted">Remember me</label>
        </div>
        <button type="submit" class="btn btn-warning fw-semibold py-2">
          Sign in to seller portal
          <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </form>

      <p class="mt-4 mb-0 text-center small text-muted">
        Seller access is available after your application is approved.
      </p>
      <p class="mt-2 mb-0 text-center small">
        Not a seller yet? <a href="{{ route('seller.join') }}" class="fw-semibold text-decoration-none">Apply to sell</a>
      </p>
    </div>
  </section>
</main>
@endsection
