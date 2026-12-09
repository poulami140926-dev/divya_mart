@extends('admin.layouts.app')

@section('title', 'Review product | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-5xl space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-wrap items-start justify-between gap-3">
    <div>
      <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-500 hover:text-orange-700">← Back to submissions</a>
      <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Review product</h1>
      <p class="mt-1 text-sm text-slate-500">
        @if ($seller)
          Submitted by {{ $seller->shop_name }} · {{ $seller->email }}
        @else
          Added by DivyaMart admin
        @endif
      </p>
    </div>
    <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $product->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($product->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $product->status === 'approved' ? 'Published' : ucfirst($product->status) }}</span>
  </div>

  @include('vendor.products._form')

  @if ($product->status === 'pending')
    <form method="POST" action="{{ route('admin.products.reject', $product) }}" class="flex justify-end border-t border-slate-200 pt-4">
      @csrf
      <button type="submit" class="rounded-md border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">Reject submission</button>
    </form>
  @endif
</main>
@endsection
