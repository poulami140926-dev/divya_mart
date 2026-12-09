@extends('admin.layouts.app')

@section('title', 'Product review | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-[1600px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Products</h1>
      <p class="mt-1 text-sm text-slate-500">Manage published products and review vendor submissions.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-md bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700">Add product</a>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif

  <div class="flex flex-wrap gap-2">
    @foreach (['' => 'All products', 'pending' => 'Pending review', 'approved' => 'Published', 'rejected' => 'Rejected'] as $value => $label)
      <a href="{{ route('admin.products.index', $value ? ['status' => $value] : []) }}" class="rounded-full border px-3 py-1.5 text-xs font-semibold {{ $status === $value ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-300 bg-white text-slate-600 hover:border-orange-400' }}">{{ $label }}</a>
    @endforeach
  </div>

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
    @if ($products->isEmpty())
      <p class="px-5 py-10 text-sm text-slate-500">No product submissions in this view.</p>
    @else
      <div class="overflow-x-auto">
        <table class="w-full min-w-[800px] text-left text-sm">
          <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
            <tr>
              <th class="px-4 py-3 sm:px-5">Product</th>
              <th class="px-4 py-3 sm:px-5">Vendor</th>
              <th class="px-4 py-3 sm:px-5">Category</th>
              <th class="px-4 py-3 sm:px-5">Selling price</th>
              <th class="px-4 py-3 sm:px-5">Status</th>
              <th class="px-4 py-3 sm:px-5">Submitted</th>
              <th class="px-4 py-3 text-right sm:px-5">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($products as $product)
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 sm:px-5">
                  <div class="flex items-center gap-3">
                    @if ($product->image_path)
                      <img src="{{ asset('storage/'.$product->image_path) }}" alt="" class="h-10 w-10 rounded-md border border-slate-200 object-cover">
                    @endif
                    <div>
                      <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                      <p class="text-xs text-slate-500">{{ $product->sku ?: 'No SKU' }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3 text-slate-600 sm:px-5">{{ $product->seller?->shop_name ?? 'DivyaMart' }}</td>
                <td class="px-4 py-3 text-slate-600 sm:px-5">{{ $product->category->name }}</td>
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹{{ number_format((float) $product->price, 2) }}</td>
                <td class="px-4 py-3 sm:px-5">
                  <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($product->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $product->status === 'approved' ? 'Published' : ucfirst($product->status) }}</span>
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">{{ $product->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3 text-right sm:px-5">
                  <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-orange-400 hover:text-orange-700">Review &amp; edit</a>
                </td>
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
