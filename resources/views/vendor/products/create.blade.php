@extends('vendor.layouts.app')

@section('title', 'Add product | DivyaMart Vendor Portal')

@section('content')
<main class="mx-auto max-w-5xl space-y-6 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <a href="{{ route('vendor.products.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-700">← Back to products</a>
      <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Create product</h1>
      <p class="mt-1 text-sm text-slate-500">Complete each step. Your listing goes live after admin approval.</p>
    </div>
    <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
      <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Admin review required
    </span>
  </div>

  @if (session('error'))
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
  @endif

  @if ($categories->isEmpty())
    <section class="rounded-lg border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
      Your assigned category is unavailable. Please contact seller support before creating a listing.
    </section>
  @else
    @include('vendor.products._form')
  @endif
</main>
@endsection
