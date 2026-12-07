@extends('vendor.layouts.app')

@section('title', 'Category requests | DivyaMart Vendor Portal')

@section('content')
<main class="mx-auto max-w-5xl space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Request a category</h1>
    <p class="mt-1 text-sm text-slate-500">Suggest a new store category for the admin team to review.</p>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('vendor.category-requests.store') }}" class="space-y-4 rounded-md border border-slate-200 bg-white p-5">
    @csrf
    <div>
      <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">New category name</label>
      <input id="name" name="name" value="{{ old('name') }}" required maxlength="120" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="e.g. Handmade decor">
      @error('name')<p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="reason" class="mb-1.5 block text-sm font-medium text-slate-700">Why is this category needed? <span class="font-normal text-slate-500">(optional)</span></label>
      <textarea id="reason" name="reason" rows="3" maxlength="1000" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="Tell us what products would fit this category.">{{ old('reason') }}</textarea>
      @error('reason')<p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="rounded-md bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700">Send category request</button>
  </form>

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
    <div class="border-b border-slate-200 px-5 py-4">
      <h2 class="text-sm font-semibold text-slate-900">Your requests</h2>
    </div>
    @if ($requests->isEmpty())
      <p class="px-5 py-8 text-sm text-slate-500">You haven’t sent any category requests.</p>
    @else
      <div class="divide-y divide-slate-100">
        @foreach ($requests as $categoryRequest)
          <article class="flex flex-wrap items-start justify-between gap-3 px-5 py-4">
            <div>
              <h3 class="text-sm font-semibold text-slate-900">{{ $categoryRequest->name }}</h3>
              @if ($categoryRequest->reason)
                <p class="mt-1 text-sm text-slate-600">{{ $categoryRequest->reason }}</p>
              @endif
              <p class="mt-1 text-xs text-slate-500">Sent {{ $categoryRequest->created_at->format('d M Y') }}</p>
            </div>
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $categoryRequest->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($categoryRequest->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
              {{ ucfirst($categoryRequest->status) }}
            </span>
          </article>
        @endforeach
      </div>
      @if ($requests->hasPages())
        <div class="border-t border-slate-200 px-4 py-3 sm:px-5">{{ $requests->links() }}</div>
      @endif
    @endif
  </section>
</main>
@endsection
