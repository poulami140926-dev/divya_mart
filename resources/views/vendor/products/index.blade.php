@extends('vendor.layouts.app')

@section('title', 'Product list | DivyaMart Vendor Portal')

@section('content')
<main class="mx-auto max-w-[1600px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Product list</h1>
      <p class="mt-1 text-sm text-slate-500">Track your product submissions and published inventory.</p>
    </div>
    <a href="{{ route('vendor.products.create') }}" class="inline-flex items-center gap-2 rounded-md bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700">
      <span aria-hidden="true">+</span> Add product
    </a>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
    @if ($products->isEmpty())
      <div class="px-5 py-12 text-center">
        <h2 class="text-sm font-semibold text-slate-900">No products yet</h2>
        <p class="mt-1 text-sm text-slate-500">Add your first product to start building your inventory.</p>
        <a href="{{ route('vendor.products.create') }}" class="mt-4 inline-flex rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Add product</a>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
          <caption class="sr-only">Your products and inventory</caption>
          <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
            <tr>
              <th scope="col" class="px-4 py-3 sm:px-5">Product</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Category</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Price</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Available</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Status</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Added</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($products as $product)
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-5">{{ $product->name }}</td>
                <td class="px-4 py-3 text-slate-600 sm:px-5">{{ $product->category->name }}</td>
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹{{ number_format((float) $product->price, 2) }}</td>
                <td class="px-4 py-3 text-slate-600 sm:px-5">{{ number_format($product->available_stock ?? $product->stock) }}</td>
                <td class="px-4 py-3 sm:px-5"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($product->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $product->status === 'approved' ? 'Published' : ucfirst($product->status) }}</span></td>
                <td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">{{ $product->created_at->format('d M Y') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if ($products->hasPages())
        <div class="border-t border-slate-200 px-4 py-3 sm:px-5">{{ $products->links() }}</div>
      @endif
    @endif
  </section>
</main>
@endsection
