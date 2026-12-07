@extends('admin.layouts.app')

@section('title', 'Category requests | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-[1600px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Category requests</h1>
    <p class="mt-1 text-sm text-slate-500">Review category suggestions submitted by vendors.</p>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
  @endif

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
    @if ($requests->isEmpty())
      <p class="px-5 py-10 text-sm text-slate-500">There are no category requests yet.</p>
    @else
      <div class="divide-y divide-slate-100">
        @foreach ($requests as $categoryRequest)
          <article class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-sm font-semibold text-slate-900">{{ $categoryRequest->name }}</h2>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $categoryRequest->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($categoryRequest->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                  {{ ucfirst($categoryRequest->status) }}
                </span>
              </div>
              <p class="mt-1 text-sm text-slate-600">{{ $categoryRequest->seller->shop_name }} · {{ $categoryRequest->seller->email }}</p>
              @if ($categoryRequest->reason)
                <p class="mt-2 text-sm text-slate-700">{{ $categoryRequest->reason }}</p>
              @endif
              <p class="mt-1 text-xs text-slate-500">
                Submitted {{ $categoryRequest->created_at->format('d M Y') }}
                @if ($categoryRequest->reviewer)
                  · Reviewed by {{ $categoryRequest->reviewer->name }} {{ $categoryRequest->reviewed_at?->format('d M Y') }}
                @endif
              </p>
            </div>
            @if ($categoryRequest->status === 'pending')
              <div class="flex shrink-0 gap-2">
                <form method="POST" action="{{ route('admin.category-requests.approve', $categoryRequest) }}">
                  @csrf
                  <button type="submit" class="rounded-md bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Approve &amp; add category</button>
                </form>
                <form method="POST" action="{{ route('admin.category-requests.reject', $categoryRequest) }}">
                  @csrf
                  <button type="submit" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Reject</button>
                </form>
              </div>
            @endif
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
