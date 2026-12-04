@extends('admin.layouts.app')

@section('title', 'Category commissions | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Growth &amp; finance</p>
      <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Category commissions</h1>
      <p class="mt-1 text-sm text-slate-500">Set a default rate for a category and customize individual subcategories when needed.</p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="inline-flex h-9 items-center rounded-md border border-slate-300 bg-white px-3.5 text-sm font-semibold text-slate-700 transition hover:border-orange-400 hover:text-orange-700">Manage categories</a>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
  @endif

  @if ($categories->isEmpty())
    <section class="rounded-md border border-slate-200 bg-white px-5 py-14 text-center">
      <h2 class="text-base font-semibold text-slate-900">No categories yet</h2>
      <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Create a top-level category before setting commission rates.</p>
      <a href="{{ route('admin.categories.create', ['type' => 'category']) }}" class="mt-3 inline-flex text-sm font-semibold text-orange-700 hover:text-orange-800">Create a category</a>
    </section>
  @else
    <form method="GET" action="{{ route('admin.commissions.index') }}" class="flex flex-col gap-3 rounded-md border border-slate-200 bg-white p-4 sm:flex-row sm:items-end">
      <div class="min-w-0 flex-1">
        <label for="commissionCategory" class="mb-1.5 block text-sm font-medium text-slate-700">Choose a category</label>
        <select id="commissionCategory" name="category" required class="h-10 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-700 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10">
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected($selectedCategory && $selectedCategory->is($category))>{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="h-10 rounded-md border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:border-orange-400 hover:text-orange-700">Load category</button>
    </form>

    @if ($selectedCategory)
      <form method="POST" action="{{ route('admin.commissions.update', $selectedCategory) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <section class="rounded-md border border-orange-200 bg-orange-50 p-4 sm:p-5">
          <div class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_12rem] sm:items-end">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Category default</p>
              <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $selectedCategory->name }}</h2>
              <p class="mt-1 text-sm text-slate-600">This rate is used by every subcategory unless you enter a custom rate below.</p>
            </div>
            <div>
              <label for="commissionPercentage" class="mb-1.5 block text-sm font-medium text-slate-700">Default commission (%)</label>
              <input id="commissionPercentage" name="commission_percentage" type="number" min="0" max="100" step="0.01" required value="{{ old('commission_percentage', $selectedCategory->commission_percentage ?? '0.00') }}" class="h-10 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-900 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
            </div>
          </div>
        </section>

        <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
          <div class="border-b border-slate-200 px-4 py-3 sm:px-5">
            <h2 class="text-sm font-semibold text-slate-900">Subcategory rates</h2>
            <p class="mt-1 text-xs text-slate-500">Leave a rate blank to inherit the category default. Set a value only when a subcategory needs a different rate.</p>
          </div>

          @if ($selectedCategory->children->isNotEmpty())
            <div class="overflow-x-auto">
              <table class="w-full min-w-[640px] text-left text-sm">
                <caption class="sr-only">Commission rates for {{ $selectedCategory->name }} subcategories</caption>
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                  <tr>
                    <th scope="col" class="px-4 py-3 sm:px-5">Subcategory</th>
                    <th scope="col" class="px-4 py-3 sm:px-5">Current rate</th>
                    <th scope="col" class="px-4 py-3 sm:px-5">Custom rate (%)</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  @foreach ($selectedCategory->children as $subcategory)
                    <tr>
                      <td class="px-4 py-3.5 font-medium text-slate-900 sm:px-5">{{ $subcategory->name }}</td>
                      <td class="px-4 py-3.5 text-slate-600 sm:px-5">
                        {{ number_format($subcategory->effectiveCommissionPercentage(), 2) }}%
                        <span class="ml-1 text-xs text-slate-500">{{ $subcategory->commission_percentage === null ? 'Inherited' : 'Custom' }}</span>
                      </td>
                      <td class="px-4 py-3.5 sm:px-5">
                        <label class="sr-only" for="subcategoryCommission{{ $subcategory->id }}">Custom commission for {{ $subcategory->name }}</label>
                        <input id="subcategoryCommission{{ $subcategory->id }}" name="subcategories[{{ $subcategory->id }}]" type="number" min="0" max="100" step="0.01" value="{{ old('subcategories.'.$subcategory->id, $subcategory->commission_percentage) }}" placeholder="Inherit {{ number_format((float) ($selectedCategory->commission_percentage ?? 0), 2) }}%" class="h-9 w-full max-w-48 rounded-md border border-slate-300 px-3 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="px-5 py-8 text-center text-sm text-slate-500">This category has no subcategories yet. Its default rate will apply to subcategories added later.</p>
          @endif
        </section>

        <div class="flex justify-end">
          <button type="submit" class="inline-flex h-10 items-center rounded-md bg-orange-500 px-5 text-sm font-semibold text-white transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">Save commission rates</button>
        </div>
      </form>
    @endif
  @endif
</main>
@endsection
