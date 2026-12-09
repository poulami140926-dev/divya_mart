@extends('admin.layouts.app')

@section('title', 'Add product | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-5xl space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div>
    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-700">← Back to products</a>
    <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Add product</h1>
    <p class="mt-1 text-sm text-slate-500">Complete each step. Products added by admins are published when saved.</p>
  </div>

  @if ($categories->isEmpty())
    <section class="rounded-lg border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
      Create an active category before adding a product.
    </section>
  @else
    @include('vendor.products._form')
  @endif
</main>
@endsection
