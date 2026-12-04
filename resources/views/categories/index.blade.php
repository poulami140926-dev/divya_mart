@extends('layouts.app')

@section('title', 'Categories | DivyaMart')

@section('content')
<section class="category-browser-section">
  <div class="container">
    <div class="section-heading">
      <div>
        <h1>Shop by <span>Category</span></h1>
        <p>Choose a category to explore its subcategories.</p>
      </div>
    </div>

    <div class="category-browser">
      <div class="row g-0">
        <aside class="col-4 col-md-3" aria-label="Categories">
          <nav class="category-browser-sidebar">
            @forelse ($categories as $category)
              <a
                class="category-browser-item {{ $selectedCategory && $selectedCategory->is($category) ? 'is-active' : '' }}"
                href="{{ route('categories', ['category' => $category->id]) }}"
                @if ($selectedCategory && $selectedCategory->is($category)) aria-current="true" @endif
              >
                {{ $category->name }}
              </a>
            @empty
              <p class="category-browser-empty">No categories available yet.</p>
            @endforelse
          </nav>
        </aside>

        <div class="col-8 col-md-9">
          <div class="category-browser-content">
            @if ($selectedCategory)
              <h2>{{ $selectedCategory->name }}</h2>
              <p class="category-browser-description">Explore {{ $selectedCategory->name }} subcategories.</p>

              @if ($selectedCategory->children->isNotEmpty())
                <div class="category-subcategory-grid">
                  @foreach ($selectedCategory->children as $subcategory)
                    <article class="category-subcategory-card">
                      @if ($subcategory->image_path)
                        <img
                          src="{{ asset('storage/' . $subcategory->image_path) }}"
                          alt=""
                          class="category-subcategory-image"
                          loading="lazy"
                          decoding="async"
                        />
                      @else
                        <div class="category-subcategory-image category-subcategory-placeholder" aria-hidden="true"></div>
                      @endif
                      <h3>{{ $subcategory->name }}</h3>
                    </article>
                  @endforeach
                </div>
              @else
                <p class="category-browser-empty">There are no subcategories in this category yet.</p>
              @endif
            @else
              <p class="category-browser-empty">No categories available yet.</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
