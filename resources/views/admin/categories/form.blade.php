@extends('admin.layouts.app')

@section('title', ($category->exists ? 'Edit' : 'Add').' Category | DivyaMart Admin')

@section('content')
@php
  $isEditing = $category->exists;
  $createType = $createType ?? 'category';
  $isSubcategory = $isEditing ? (bool) $category->parent_id : $createType === 'subcategory';
  $parentSelection = old('parent_id', $selectedParentId);
  $hasChildren = $isEditing && $category->children()->withTrashed()->exists();
  $selectedParentCategory = $isSubcategory
    ? $parentCategories->firstWhere('id', (int) $parentSelection)
    : null;
  $parentCommissionDefault = $selectedParentCategory?->commission_percentage;
@endphp

<main class="mx-auto max-w-3xl space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-orange-700">
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    Back to categories
  </a>

  <div>
    <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Catalog</p>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">{{ $isEditing ? 'Edit '.$category->name : ($isSubcategory ? 'Add subcategory' : 'Add category') }}</h1>
    <p class="mt-1 text-sm text-slate-500">Set the name and parent relationship for this catalog item.</p>
  </div>

  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-md border border-slate-200 bg-white p-4 sm:p-6">
    @csrf
    @if ($isEditing)
      @method('PUT')
    @else
      <input type="hidden" name="type" value="{{ $createType }}" />
    @endif

    <div>
      <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Name <span class="text-red-600" aria-hidden="true">*</span></label>
      <input id="name" name="name" type="text" maxlength="120" required value="{{ old('name', $category->name) }}" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm text-slate-900 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
      @error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>

    @if (!$isEditing && !$isSubcategory)
      <input type="hidden" name="parent_id" value="" />
      <p class="rounded-md bg-slate-50 px-3 py-2 text-xs text-slate-600">This will be created as a top-level category. Add subcategories from the category list.</p>
    @elseif (!$isEditing && $isSubcategory && $parentCategories->isEmpty())
      <input type="hidden" name="parent_id" value="" />
      <p class="rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">Create a top-level category before adding a subcategory. <a href="{{ route('admin.categories.create', ['type' => 'category']) }}" class="font-semibold underline">Add a category</a>.</p>
    @elseif (!$hasChildren)
      <div>
        <label for="parent_id" class="mb-1.5 block text-sm font-medium text-slate-700">Parent category</label>
        <select id="parent_id" name="parent_id" @required(!$isEditing && $isSubcategory) class="h-10 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-700 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10">
          <option value="">None — top-level category</option>
          @foreach ($parentCategories as $parentCategory)
            <option value="{{ $parentCategory->id }}" data-default-commission="{{ number_format((float) ($parentCategory->commission_percentage ?? 0), 2, '.', '') }}" @selected((string) $parentCategory->id === (string) $parentSelection)>{{ $parentCategory->name }}</option>
          @endforeach
        </select>
        <p class="mt-1 text-xs text-slate-500">Choose a parent to make this a subcategory. Leave blank for a top-level category.</p>
        @error('parent_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
    @else
      <input type="hidden" name="parent_id" value="" />
      <p class="rounded-md bg-slate-50 px-3 py-2 text-xs text-slate-600">This category has subcategories, so it remains at the top level.</p>
    @endif

    @if (!$isSubcategory)
      <div>
        <label for="commission_percentage" class="mb-1.5 block text-sm font-medium text-slate-700">Default commission (%)</label>
        <input id="commission_percentage" name="commission_percentage" type="number" min="0" max="100" step="0.01" required value="{{ old('commission_percentage', $category->commission_percentage ?? '0.00') }}" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm text-slate-900 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
        <p class="mt-1 text-xs text-slate-500">This rate applies to every subcategory unless you set a custom rate.</p>
        @error('commission_percentage')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
    @else
      <div>
        <label for="commission_percentage" class="mb-1.5 block text-sm font-medium text-slate-700">Subcategory commission override (%) <span class="font-normal text-slate-400">(optional)</span></label>
        <input id="commission_percentage" name="commission_percentage" type="number" min="0" max="100" step="0.01" value="{{ old('commission_percentage', $category->commission_percentage) }}" placeholder="{{ $parentCommissionDefault !== null ? number_format((float) $parentCommissionDefault, 2).'%' : 'Uses parent default' }}" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm text-slate-900 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
        <p id="commissionHelp" class="mt-1 text-xs text-slate-500">
          @if ($selectedParentCategory)
            Leave blank to inherit {{ $selectedParentCategory->name }}'s default commission ({{ number_format((float) ($parentCommissionDefault ?? 0), 2) }}%).
          @else
            Leave blank to use the selected parent category's default commission.
          @endif
        </p>
        @error('commission_percentage')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
    @endif

    <div>
      <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">Description <span class="font-normal text-slate-400">(optional)</span></label>
      <textarea id="description" name="description" rows="4" maxlength="2000" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10">{{ old('description', $category->description) }}</textarea>
      @error('description')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700">Image <span class="font-normal text-slate-400">(optional)</span></label>
      <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-md border border-slate-300 bg-white text-sm text-slate-700 file:mr-3 file:border-0 file:border-r file:border-slate-300 file:bg-slate-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-100" />
      <p class="mt-1 text-xs text-slate-500">JPG, PNG, or WebP. Maximum file size: 2 MB.</p>
      @error('image')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      @if ($category->image_path)
        <div class="mt-3 flex items-center gap-3">
          <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($category->image_path) }}" alt="{{ $category->name }}" class="h-16 w-16 rounded border border-slate-200 object-cover" />
          <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="rounded border-slate-300 text-orange-600 focus:ring-orange-500" />
            Remove current image
          </label>
        </div>
      @endif
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
      <a href="{{ route('admin.categories.index') }}" class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
      <button type="submit" @disabled(!$isEditing && $isSubcategory && $parentCategories->isEmpty()) class="inline-flex h-9 items-center justify-center rounded-md bg-orange-500 px-4 text-sm font-semibold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">{{ $isEditing ? 'Save changes' : 'Create category' }}</button>
    </div>
  </form>
</main>
@endsection

@if ($isSubcategory)
  @push('scripts')
    <script>
      const parentCategorySelect = document.getElementById('parent_id');
      const commissionHelp = document.getElementById('commissionHelp');
      const commissionInput = document.getElementById('commission_percentage');

      if (parentCategorySelect && commissionHelp && commissionInput) {
        parentCategorySelect.addEventListener('change', function () {
          const option = parentCategorySelect.options[parentCategorySelect.selectedIndex];
          const commission = option.dataset.defaultCommission;
          const categoryName = option.textContent.trim();

          commissionInput.placeholder = commission ? `${commission}%` : 'Uses parent default';
          commissionHelp.textContent = commission
            ? `Leave blank to inherit ${categoryName}'s default commission (${commission}%).`
            : "Leave blank to use the selected parent category's default commission.";
        });
      }
    </script>
  @endpush
@endif
