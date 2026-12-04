@extends('admin.layouts.app')

@php($isEditing = $banner->exists)

@section('title', ($isEditing ? 'Edit' : 'Add').' home banner | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-3xl space-y-5 p-4 pb-24 sm:p-6 sm:pb-24">
  <a href="{{ route('admin.web-settings.banners.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-orange-700">
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    Back to home banners
  </a>
  <div>
    <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Web settings</p>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">{{ $isEditing ? 'Edit home banner' : 'Add home banner' }}</h1>
    <p class="mt-1 text-sm text-slate-500">Choose the image and link for this homepage banner.</p>
  </div>

  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ $isEditing ? route('admin.web-settings.banners.update', $banner) : route('admin.web-settings.banners.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-md border border-slate-200 bg-white p-4 sm:p-6">
    @csrf
    @if ($isEditing) @method('PUT') @endif

    <div>
      <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700">Accessible image description <span class="text-red-600" aria-hidden="true">*</span></label>
      <input id="title" name="title" maxlength="180" required value="{{ old('title', $banner->title) }}" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
      @error('title')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>

    <div>
      <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700">Banner image {{ $isEditing ? '' : '*' }}</label>
      <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @required(!$isEditing) class="block w-full rounded-md border border-slate-300 bg-white text-sm text-slate-700 file:mr-3 file:border-0 file:border-r file:border-slate-300 file:bg-slate-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-100" />
      <p class="mt-1 text-xs text-slate-500">JPG, PNG, or WebP. Maximum file size: 5 MB.</p>
      @error('image')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      @if ($isEditing)
        <img src="{{ asset('storage/' . $banner->image_path) }}" alt="" class="mt-3 h-24 w-40 rounded border border-slate-200 object-cover" />
      @endif
    </div>

    <div>
      <label for="link_url" class="mb-1.5 block text-sm font-medium text-slate-700">Banner link <span class="text-red-600" aria-hidden="true">*</span></label>
      <input id="link_url" name="link_url" maxlength="2048" required placeholder="/products" value="{{ old('link_url', $banner->link_url) }}" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
      <p class="mt-1 text-xs text-slate-500">The entire banner image will link to this destination.</p>
      @error('link_url')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
      <div>
        <label for="sort_order" class="mb-1.5 block text-sm font-medium text-slate-700">Display order</label>
        <input id="sort_order" name="sort_order" type="number" min="0" max="9999" required value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="h-10 w-full rounded-md border border-slate-300 px-3 text-sm outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
        <p class="mt-1 text-xs text-slate-500">Use 0 to add at the end. Existing banners shift automatically.</p>
        @error('sort_order')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
      </div>
      <label class="inline-flex items-center gap-2 self-end pb-2 text-sm text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEditing ? $banner->is_active : true)) class="rounded border-slate-300 text-orange-600 focus:ring-orange-500" />
        Show on customer homepage
      </label>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
      <a href="{{ route('admin.web-settings.banners.index') }}" class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4 text-sm font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
      <button type="submit" class="inline-flex h-9 items-center justify-center rounded-md bg-orange-500 px-4 text-sm font-semibold text-white hover:bg-orange-600">{{ $isEditing ? 'Save changes' : 'Create banner' }}</button>
    </div>
  </form>
</main>
@endsection
