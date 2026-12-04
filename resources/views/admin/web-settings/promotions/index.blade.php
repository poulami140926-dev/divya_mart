@extends('admin.layouts.app')

@section('title', 'Offers and promotions | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Web settings</p>
      <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Offers &amp; promotions</h1>
      <p class="mt-1 text-sm text-slate-500">Manage promotional tiles and offer callouts shown on the customer homepage.</p>
    </div>
    <a href="{{ route('admin.web-settings.promotions.create') }}" class="inline-flex h-9 items-center justify-center rounded-md bg-orange-500 px-3.5 text-sm font-semibold text-white transition hover:bg-orange-600">Add promotion</a>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
    @if ($promotions->isNotEmpty())
      <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
          <caption class="sr-only">Homepage offers and promotions</caption>
          <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
            <tr>
              <th scope="col" class="px-4 py-3 sm:px-5">Image</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Promotion</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Placement</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Status</th>
              <th scope="col" class="px-4 py-3 text-right sm:px-5">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($promotions as $promotion)
              <tr class="hover:bg-slate-50/70">
                <td class="px-4 py-3.5 sm:px-5"><img src="{{ $promotion->imageUrl() }}" alt="" class="h-12 w-20 rounded border border-slate-200 object-cover" /></td>
                <td class="px-4 py-3.5 sm:px-5">
                  @if ($promotion->label)<p class="text-xs font-semibold uppercase text-orange-700">{{ $promotion->label }}</p>@endif
                  <p class="font-medium text-slate-900">{{ $promotion->title }}</p>
                </td>
                <td class="px-4 py-3.5 text-slate-600 sm:px-5">{{ $promotion->placement === 'tile' ? 'Promo tile' : 'Offer callout' }}</td>
                <td class="px-4 py-3.5 sm:px-5">
                  <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $promotion->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $promotion->is_active ? 'Active' : 'Hidden' }}</span>
                </td>
                <td class="px-4 py-3.5 sm:px-5">
                  <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.web-settings.promotions.edit', $promotion) }}" class="inline-flex h-8 items-center rounded-md border border-slate-300 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:border-orange-400 hover:text-orange-700">Edit</a>
                    <form method="POST" action="{{ route('admin.web-settings.promotions.destroy', $promotion) }}" onsubmit="return confirm('Delete this homepage promotion?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="h-8 rounded-md border border-slate-300 bg-white px-2.5 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-700">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="px-5 py-14 text-center">
        <h2 class="text-base font-semibold text-slate-900">No promotions</h2>
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Add a promo tile or offer callout to display it on the customer homepage.</p>
        <a href="{{ route('admin.web-settings.promotions.create') }}" class="mt-3 inline-flex text-sm font-semibold text-orange-700 hover:text-orange-800">Add a promotion</a>
      </div>
    @endif
  </section>
</main>
@endsection
