@extends('admin.layouts.app')

@section('title', 'Categories | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-[1400px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Catalog</p>
      <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Categories</h1>
      <p class="mt-1 text-sm text-slate-500">Organize the catalog with top-level categories and subcategories.</p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('admin.categories.create', ['type' => 'category']) }}" class="inline-flex h-9 items-center rounded-md bg-orange-500 px-3.5 text-sm font-semibold text-white transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">Add category</a>
      <a href="{{ route('admin.categories.create', ['type' => 'subcategory']) }}" class="inline-flex h-9 items-center rounded-md border border-slate-300 bg-white px-3.5 text-sm font-semibold text-slate-700 transition hover:border-orange-400 hover:text-orange-700">Add subcategory</a>
    </div>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
  @endif

  @php
    $hasFilters = $search !== '' || $type !== '' || $parentId !== '';
    $preservedFilters = array_filter([
      'search' => $search,
      'type' => $type,
      'parent_id' => $parentId,
    ], fn ($value) => $value !== '' && $value !== null);
    $clearFiltersUrl = route('admin.categories.index', $trashed ? ['trashed' => 1] : []);
  @endphp

  <section aria-label="Category totals" class="grid grid-cols-2 divide-x divide-slate-200 overflow-hidden rounded-md border border-slate-200 bg-white sm:max-w-lg">
    <div class="px-4 py-3">
      <p class="text-xs font-medium text-slate-500">Categories</p>
      <p class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($categoryCount) }}</p>
    </div>
    <div class="px-4 py-3">
      <p class="text-xs font-medium text-slate-500">Subcategories</p>
      <p class="mt-1 text-xl font-semibold text-slate-900">{{ number_format($subcategoryCount) }}</p>
    </div>
  </section>

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:px-5">
      <div class="flex items-center gap-5 border-b border-slate-200 text-sm sm:border-0">
        <a href="{{ route('admin.categories.index', $preservedFilters) }}" class="border-b-2 px-0.5 pb-2 font-medium {{ !$trashed ? 'border-orange-500 text-orange-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}" @if (!$trashed) aria-current="page" @endif>Active</a>
        <a href="{{ route('admin.categories.index', array_merge($preservedFilters, ['trashed' => 1])) }}" class="border-b-2 px-0.5 pb-2 font-medium {{ $trashed ? 'border-orange-500 text-orange-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}" @if ($trashed) aria-current="page" @endif>Recently deleted</a>
      </div>
      <form method="GET" action="{{ route('admin.categories.index') }}" class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(14rem,1fr)_10rem_14rem_auto]">
        @if ($trashed)
          <input type="hidden" name="trashed" value="1" />
        @endif
        <label class="sr-only" for="categorySearch">Search categories</label>
        <input id="categorySearch" type="search" name="search" value="{{ $search }}" placeholder="Search by name or description" class="h-9 min-w-0 rounded-md border border-slate-300 px-3 text-sm outline-none placeholder:text-slate-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
        <label class="sr-only" for="categoryType">Filter by type</label>
        <select id="categoryType" name="type" class="h-9 rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-700 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10">
          <option value="">All types</option>
          <option value="category" @selected($type === 'category')>Categories</option>
          <option value="subcategory" @selected($type === 'subcategory')>Subcategories</option>
        </select>
        <label class="sr-only" for="categoryParent">Filter by parent category</label>
        <select id="categoryParent" name="parent_id" class="h-9 rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-700 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10">
          <option value="">Any parent category</option>
          @foreach ($parentCategories as $parentCategory)
            <option value="{{ $parentCategory->id }}" @selected((string) $parentCategory->id === (string) $parentId)>
              {{ $parentCategory->name }}{{ $parentCategory->trashed() ? ' (deleted)' : '' }}
            </option>
          @endforeach
        </select>
        <div class="flex gap-2">
          <button type="submit" class="h-9 rounded-md border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 hover:bg-slate-50">Apply</button>
          @if ($hasFilters)
            <a href="{{ $clearFiltersUrl }}" class="inline-flex h-9 items-center rounded-md px-2 text-sm font-medium text-slate-600 hover:text-orange-700">Clear</a>
          @endif
        </div>
      </form>
    </div>

    @if ($categories->isNotEmpty())
      <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-sm">
          <caption class="sr-only">{{ $trashed ? 'Recently deleted categories' : 'Active categories and subcategories' }}</caption>
          <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
            <tr>
              <th scope="col" class="px-4 py-3 sm:px-5">Image</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Name</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Type</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Parent category</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Commission</th>
              <th scope="col" class="px-4 py-3 sm:px-5">{{ $trashed ? 'Deleted' : 'Created' }}</th>
              <th scope="col" class="px-4 py-3 text-right sm:px-5">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($categories as $category)
              <tr class="hover:bg-slate-50/70">
                <td class="px-4 py-3.5 sm:px-5">
                  @if ($category->image_path)
                    <img src="{{ asset('storage/' . $category->image_path) }}"
                    alt="{{ $category->name }}"
                    class="h-10 w-10 rounded border border-slate-200 object-cover">
                  @else
                    <span class="text-xs text-slate-400">—</span>
                  @endif
                </td>
                <td class="px-4 py-3.5 sm:px-5">
                  <p class="font-medium text-slate-900">{{ $category->name }}</p>
                  @if ($category->description)
                    <p class="mt-0.5 max-w-md truncate text-xs text-slate-500">{{ $category->description }}</p>
                  @endif
                </td>
                <td class="px-4 py-3.5 text-slate-600 sm:px-5">{{ $category->parent_id ? 'Subcategory' : 'Category' }}</td>
                <td class="px-4 py-3.5 text-slate-600 sm:px-5">{{ $category->parent?->name ?? '—' }}</td>
                <td class="px-4 py-3.5 text-slate-600 sm:px-5">
                  <span class="font-medium text-slate-900">{{ number_format($category->effectiveCommissionPercentage(), 2) }}%</span>
                  @if ($category->parent_id)
                    <span class="mt-0.5 block text-xs text-slate-500">{{ $category->commission_percentage === null ? 'Inherited' : 'Custom rate' }}</span>
                  @else
                    <span class="mt-0.5 block text-xs text-slate-500">Default for subcategories</span>
                  @endif
                </td>
                <td class="whitespace-nowrap px-4 py-3.5 text-slate-500 sm:px-5">{{ ($trashed ? $category->deleted_at : $category->created_at)?->format('M j, Y') ?? '—' }}</td>
                <td class="px-4 py-3.5 sm:px-5">
                  <div class="flex justify-end gap-2">
                    @if ($trashed)
                      <form method="POST" action="{{ route('admin.categories.restore', $category) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="h-8 rounded-md border border-slate-300 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:border-orange-400 hover:text-orange-700">Restore</button>
                      </form>
                    @else
                      <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex h-8 items-center rounded-md border border-slate-300 bg-white px-2.5 text-xs font-semibold text-slate-700 hover:border-orange-400 hover:text-orange-700">Edit</a>
                      <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Move this item to Recently deleted? Categories will also move their active subcategories.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-8 rounded-md border border-slate-300 bg-white px-2.5 text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-700">Delete</button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if ($categories->hasPages())
        <div class="border-t border-slate-200 px-4 py-3 sm:px-5">{{ $categories->links() }}</div>
      @endif
    @else
      <div class="px-5 py-14 text-center">
        <h2 class="text-base font-semibold text-slate-900">{{ $hasFilters ? 'No matching categories' : ($trashed ? 'Nothing in Recently deleted' : 'No categories yet') }}</h2>
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
          @if ($hasFilters)
            Adjust or clear your search and filters.
          @elseif ($trashed)
            Categories you soft delete will appear here and can be restored.
          @else
            Add a top-level category first, then organize it with subcategories.
          @endif
        </p>
        @if ($hasFilters)
          <a href="{{ $clearFiltersUrl }}" class="mt-3 inline-flex text-sm font-semibold text-orange-700 hover:text-orange-800">Clear filters</a>
        @endif
      </div>
    @endif
  </section>
</main>
@endsection
