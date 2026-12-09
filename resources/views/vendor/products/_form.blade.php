@php
  $isAdminReview = $isAdminReview ?? false;
  $selectedCategoryId = old('category_id', $product->category_id ?? $categories->first()?->id);
  $commissionRate = $seller->commission_percentage ?? 0;
  $existingVariantRows = $product->exists
    ? $product->variants->map(fn ($variant) => [
        'id' => $variant->id,
        'attribute_set' => $variant->attributes['set'] ?? '',
        'size' => $variant->attributes['size'] ?? '',
        'color' => $variant->attributes['color'] ?? '',
        'material' => $variant->attributes['material'] ?? '',
        'custom_attribute' => $variant->attributes['other'] ?? '',
        'variant_sku' => $variant->sku,
        'variant_price' => $variant->price,
        'variant_stock' => $variant->stock,
        'status' => $variant->is_active ? 'active' : 'inactive',
        'image_path' => $variant->image_path,
      ])->all()
    : [];
  $variantRows = old('variants', $existingVariantRows);
@endphp

<form id="productWizard" method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
  @csrf
  @if ($isAdminReview)
    @method('PUT')
  @endif

  @if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
      Please check the highlighted fields before continuing.
    </div>
  @endif

  <nav aria-label="Product creation steps" class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
    <ol class="grid grid-cols-3 gap-2 sm:grid-cols-6 sm:gap-3">
      @foreach (['Basic info', 'Images', 'Pricing & tax', 'Inventory', 'Variants', 'Shipping & returns'] as $step => $label)
        <li>
          <button type="button" data-wizard-step="{{ $step }}" class="group flex w-full flex-col items-center gap-1.5 text-center">
            <span data-step-number class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 bg-white text-xs font-semibold text-slate-500">{{ $step + 1 }}</span>
            <span data-step-label class="text-[11px] font-medium text-slate-500 sm:text-xs">{{ $label }}</span>
          </button>
        </li>
      @endforeach
    </ol>
    <div class="mt-4 h-1 overflow-hidden rounded-full bg-slate-100">
      <div id="wizardProgress" class="h-full rounded-full bg-orange-500 transition-all" style="width: 16.6667%"></div>
    </div>
    <p id="wizardStepLabel" class="mt-2 text-xs text-slate-500" aria-live="polite">Step 1 of 6</p>
  </nav>

  <section data-wizard-panel="0" class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 sm:p-7">
    <header>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Step 1</p>
      <h2 class="mt-1 text-lg font-semibold text-slate-900">Basic product information</h2>
      <p class="mt-1 text-sm text-slate-500">Add the product details customers and search engines will see.</p>
    </header>
    <div class="grid gap-5 sm:grid-cols-2">
      <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Product name <span class="text-red-600">*</span></label>
        <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="150" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="e.g. Handcrafted brass diya">
        @error('name')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="slug" class="mb-1.5 block text-sm font-medium text-slate-700">Product slug (SEO URL) <span class="text-red-600">*</span></label>
        <div class="flex overflow-hidden rounded-md border border-slate-300 focus-within:border-orange-500 focus-within:ring-2 focus-within:ring-orange-500/10">
          <span class="flex items-center border-r border-slate-200 bg-slate-50 px-3 text-xs text-slate-500">/products/</span>
          <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" required maxlength="180" pattern="[A-Za-z0-9_\-]+" class="min-w-0 flex-1 px-3 py-2.5 text-sm outline-none" placeholder="handcrafted-brass-diya">
        </div>
        <p class="mt-1 text-xs text-slate-500">Generated from the product name. You can edit it.</p>
        @error('slug')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div class="sm:col-span-2">
        <label for="short_description" class="mb-1.5 block text-sm font-medium text-slate-700">Short description</label>
        <input id="short_description" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="500" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="A short summary for product cards">
        @error('short_description')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">Full description <span class="text-red-600">*</span></label>
        <textarea id="description" name="description" rows="5" required maxlength="10000" class="w-full resize-y rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="Describe the product, its features, materials, dimensions and care instructions.">{{ old('description', $product->description) }}</textarea>
        @error('description')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700">Category / subcategory <span class="text-red-600">*</span></label>
        <select id="category_id" name="category_id" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
          @foreach ($categories as $categoryOption)
            @php($rate = $seller->commission_percentage ?? $categoryOption->effectiveCommissionPercentage())
            <option value="{{ $categoryOption->id }}" data-commission-rate="{{ number_format((float) $rate, 2, '.', '') }}" @selected((string) $categoryOption->id === (string) $selectedCategoryId)>
              {{ $categoryOption->parent_id ? '— ' : '' }}{{ $categoryOption->name }}
            </option>
          @endforeach
        </select>
        <p class="mt-1 text-xs text-slate-500">You can choose your assigned category or one of its subcategories.</p>
        @error('category_id')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="brand" class="mb-1.5 block text-sm font-medium text-slate-700">Brand</label>
        <input id="brand" name="brand" value="{{ old('brand', $product->brand) }}" maxlength="120" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="Brand name">
        @error('brand')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="product_type" class="mb-1.5 block text-sm font-medium text-slate-700">Product type <span class="text-red-600">*</span></label>
        <select id="product_type" name="product_type" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
          @foreach (['physical' => 'Physical product', 'digital' => 'Digital product', 'service' => 'Service'] as $value => $label)
            <option value="{{ $value }}" @selected(old('product_type', $product->product_type ?? 'physical') === $value)>{{ $label }}</option>
          @endforeach
        </select>
        @error('product_type')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="sku" class="mb-1.5 block text-sm font-medium text-slate-700">Product SKU</label>
        <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="80" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="e.g. DIYA-BR-001">
        @error('sku')<p data-wizard-error-step="0" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
    </div>
  </section>

  <section data-wizard-panel="1" hidden class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 sm:p-7">
    <header>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Step 2</p>
      <h2 class="mt-1 text-lg font-semibold text-slate-900">Product images &amp; media</h2>
      <p class="mt-1 text-sm text-slate-500">Use clear, well-lit product photos. JPG, PNG or WebP up to 5 MB each.</p>
    </header>
    <div class="grid gap-5 sm:grid-cols-2">
      <div class="sm:col-span-2">
        <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700">Main image <span class="text-red-600">*</span></label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" {{ $product->image_path ? '' : 'required' }} class="block w-full rounded-md border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:border-0 file:bg-slate-50 file:px-3 file:py-2.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-100">
        @if ($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="Current main product image" class="mt-3 h-24 w-24 rounded-md border border-slate-200 object-cover">@endif
        @error('image')<p data-wizard-error-step="1" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="gallery_images" class="mb-1.5 block text-sm font-medium text-slate-700">Gallery images</label>
        <input id="gallery_images" name="gallery_images[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-md border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:border-0 file:bg-slate-50 file:px-3 file:py-2.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-100">
        <p class="mt-1 text-xs text-slate-500">Add up to 8. Uploading new files replaces the current gallery.</p>
        @if ($product->gallery_images)
          <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($product->gallery_images as $galleryImage)
              <img src="{{ asset('storage/'.$galleryImage) }}" alt="" class="h-14 w-14 rounded border border-slate-200 object-cover">
            @endforeach
          </div>
        @endif
        @error('gallery_images')<p data-wizard-error-step="1" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
        @error('gallery_images.*')<p data-wizard-error-step="1" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="thumbnail" class="mb-1.5 block text-sm font-medium text-slate-700">Thumbnail</label>
        <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-md border border-slate-300 bg-white text-sm text-slate-600 file:mr-3 file:border-0 file:bg-slate-50 file:px-3 file:py-2.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-100">
        @if ($product->thumbnail_path)<img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="Current product thumbnail" class="mt-3 h-16 w-16 rounded border border-slate-200 object-cover">@endif
        @error('thumbnail')<p data-wizard-error-step="1" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
    </div>
  </section>

  <section data-wizard-panel="2" hidden class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 sm:p-7">
    <header>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Step 3</p>
      <h2 class="mt-1 text-lg font-semibold text-slate-900">Pricing &amp; tax management</h2>
      <p class="mt-1 text-sm text-slate-500">Set your retail price and tax rate. Commission is estimated from your assigned rate.</p>
    </header>
    <div class="grid gap-5 sm:grid-cols-2">
      <div>
        <label for="mrp" class="mb-1.5 block text-sm font-medium text-slate-700">MRP (₹) <span class="text-red-600">*</span></label>
        <input id="mrp" name="mrp" type="number" min="0.01" max="99999999.99" step="0.01" required value="{{ old('mrp', $product->mrp) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('mrp')<p data-wizard-error-step="2" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="selling_price" class="mb-1.5 block text-sm font-medium text-slate-700">Selling price (₹) <span class="text-red-600">*</span></label>
        <input id="selling_price" name="selling_price" type="number" min="0.01" max="99999999.99" step="0.01" required value="{{ old('selling_price', $product->price) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('selling_price')<p data-wizard-error-step="2" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="cost_price" class="mb-1.5 block text-sm font-medium text-slate-700">Cost price (₹)</label>
        <input id="cost_price" name="cost_price" type="number" min="0" max="99999999.99" step="0.01" value="{{ old('cost_price', $product->cost_price) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('cost_price')<p data-wizard-error-step="2" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="gst_rate" class="mb-1.5 block text-sm font-medium text-slate-700">GST rate (%) <span class="text-red-600">*</span></label>
        <input id="gst_rate" name="gst_rate" type="number" min="0" max="100" step="0.01" required value="{{ old('gst_rate', $product->gst_rate ?? '0') }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('gst_rate')<p data-wizard-error-step="2" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
    </div>
    <div class="rounded-lg border border-orange-100 bg-orange-50 p-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <p class="text-sm font-semibold text-slate-900">Estimated admin commission</p>
          <p class="mt-1 text-xs text-slate-600"><span id="commissionRate">{{ number_format((float) $commissionRate, 2) }}</span>% of selling price</p>
        </div>
        <p class="text-xl font-bold text-orange-800" id="commissionAmount" aria-live="polite">₹0.00</p>
      </div>
      <p class="mt-2 text-xs text-slate-500">Final rate follows your seller agreement or the selected category commission.</p>
    </div>
  </section>

  <section data-wizard-panel="3" hidden class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 sm:p-7">
    <header>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Step 4</p>
      <h2 class="mt-1 text-lg font-semibold text-slate-900">Inventory management</h2>
      <p class="mt-1 text-sm text-slate-500">Set your starting stock and the threshold for low-stock reminders.</p>
    </header>
    <div class="grid gap-5 sm:grid-cols-3">
      <div>
        <label for="stock_quantity" class="mb-1.5 block text-sm font-medium text-slate-700">Stock quantity <span class="text-red-600">*</span></label>
        <input id="stock_quantity" name="stock_quantity" type="number" min="0" max="1000000" step="1" required value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('stock_quantity')<p data-wizard-error-step="3" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="available_stock" class="mb-1.5 block text-sm font-medium text-slate-700">Available stock <span class="text-red-600">*</span></label>
        <input id="available_stock" name="available_stock" type="number" min="0" max="1000000" step="1" required value="{{ old('available_stock', $product->available_stock ?? 0) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('available_stock')<p data-wizard-error-step="3" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="low_stock_threshold" class="mb-1.5 block text-sm font-medium text-slate-700">Low-stock threshold <span class="text-red-600">*</span></label>
        <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="0" max="1000000" step="1" required value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('low_stock_threshold')<p data-wizard-error-step="3" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
    </div>
  </section>

  <section data-wizard-panel="4" hidden class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 sm:p-7">
    <header class="flex flex-wrap items-start justify-between gap-3">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Step 5</p>
        <h2 class="mt-1 text-lg font-semibold text-slate-900">Variants &amp; attributes</h2>
        <p class="mt-1 text-sm text-slate-500">Add size, color, material or other options. Each variant needs a unique SKU.</p>
      </div>
      <button type="button" id="addVariantButton" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-orange-400 hover:text-orange-700">Add variant</button>
    </header>
    <div id="variantRows" class="space-y-4">
      @foreach ($variantRows as $index => $variant)
        <article class="rounded-lg border border-slate-200 p-4" data-variant-row>
          <div class="mb-3 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-800">Variant <span data-variant-number>{{ $loop->iteration }}</span></h3>
            <button type="button" data-remove-variant class="text-xs font-medium text-red-700 hover:text-red-900">Remove</button>
          </div>
          @if (!empty($variant['id']))<input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant['id'] }}">@endif
          <div class="grid gap-4 sm:grid-cols-3">
            @foreach (['attribute_set' => 'Attribute set', 'size' => 'Size', 'color' => 'Color', 'material' => 'Material', 'custom_attribute' => 'Other attribute'] as $field => $label)
              <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">{{ $label }}</label>
                <input name="variants[{{ $index }}][{{ $field }}]" value="{{ $variant[$field] ?? '' }}" maxlength="120" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
              </div>
            @endforeach
            <div>
              <label class="mb-1 block text-xs font-medium text-slate-600">Variant SKU <span class="text-red-600">*</span></label>
              <input name="variants[{{ $index }}][variant_sku]" value="{{ $variant['variant_sku'] ?? '' }}" required maxlength="80" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
              @error("variants.$index.variant_sku")<p data-wizard-error-step="4" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="mb-1 block text-xs font-medium text-slate-600">Variant price (₹) <span class="font-normal">optional</span></label>
              <input name="variants[{{ $index }}][variant_price]" type="number" min="0.01" step="0.01" value="{{ $variant['variant_price'] ?? '' }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
            </div>
            <div>
              <label class="mb-1 block text-xs font-medium text-slate-600">Variant stock <span class="text-red-600">*</span></label>
              <input name="variants[{{ $index }}][variant_stock]" type="number" min="0" max="1000000" value="{{ $variant['variant_stock'] ?? 0 }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
            </div>
            <div>
              <label class="mb-1 block text-xs font-medium text-slate-600">Variant image</label>
              <input name="variants[{{ $index }}][variant_image]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-600">
              @if (!empty($variant['image_path']))<img src="{{ asset('storage/'.$variant['image_path']) }}" alt="Current variant image" class="mt-2 h-12 w-12 rounded border border-slate-200 object-cover">@endif
            </div>
            <div>
              <label class="mb-1 block text-xs font-medium text-slate-600">Variant status</label>
              <select name="variants[{{ $index }}][status]" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="active" @selected(($variant['status'] ?? 'active') === 'active')>Active</option>
                <option value="inactive" @selected(($variant['status'] ?? 'active') === 'inactive')>Inactive</option>
              </select>
            </div>
          </div>
        </article>
      @endforeach
    </div>
    <p id="noVariantsMessage" @if (count($variantRows)) hidden @endif class="rounded-md bg-slate-50 px-4 py-5 text-center text-sm text-slate-500">No variants added. This product will use the main product SKU and stock.</p>
    @error('variants')<p data-wizard-error-step="4" class="text-xs text-red-700">{{ $message }}</p>@enderror
    @error('variants.*.variant_sku')<p data-wizard-error-step="4" class="text-xs text-red-700">{{ $message }}</p>@enderror
  </section>

  <section data-wizard-panel="5" hidden class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 sm:p-7">
    <header>
      <p class="text-xs font-semibold uppercase tracking-wide text-orange-700">Step 6</p>
      <h2 class="mt-1 text-lg font-semibold text-slate-900">Shipping &amp; return settings</h2>
      <p class="mt-1 text-sm text-slate-500">Add package details and the delivery/return conditions for this item.</p>
    </header>
    <div class="grid gap-5 sm:grid-cols-3">
      @foreach (['shipping_weight' => 'Weight (kg)', 'length' => 'Length (cm)', 'width' => 'Width (cm)', 'height' => 'Height (cm)'] as $field => $label)
        <div>
          <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
          <input id="{{ $field }}" name="{{ $field }}" type="number" min="0.01" step="0.01" value="{{ old($field, $product->{$field}) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
          @error($field)<p data-wizard-error-step="5" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
        </div>
      @endforeach
      <div>
        <label for="shipping_class" class="mb-1.5 block text-sm font-medium text-slate-700">Shipping class</label>
        <input id="shipping_class" name="shipping_class" value="{{ old('shipping_class', $product->shipping_class) }}" maxlength="80" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="Standard, fragile, oversized...">
      </div>
      <div>
        <label for="shipping_charge" class="mb-1.5 block text-sm font-medium text-slate-700">Shipping charge (₹) <span class="text-red-600">*</span></label>
        <input id="shipping_charge" name="shipping_charge" type="number" min="0" step="0.01" value="{{ old('shipping_charge', $product->shipping_charge ?? 0) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('shipping_charge')<p data-wizard-error-step="5" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="free_shipping" class="mb-1.5 block text-sm font-medium text-slate-700">Free shipping eligibility</label>
        <select id="free_shipping" name="free_shipping" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm">
          <option value="0" @selected(!old('free_shipping', $product->free_shipping ?? false))>Not eligible</option>
          <option value="1" @selected((bool) old('free_shipping', $product->free_shipping ?? false))>Eligible</option>
        </select>
      </div>
      <div>
        <label for="return_eligible" class="mb-1.5 block text-sm font-medium text-slate-700">Return eligibility</label>
        <select id="return_eligible" name="return_eligible" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm">
          <option value="1" @selected((bool) old('return_eligible', $product->return_eligible ?? true))>Returns accepted</option>
          <option value="0" @selected(!old('return_eligible', $product->return_eligible ?? true))>Non-returnable</option>
        </select>
      </div>
      <div>
        <label for="return_period_days" class="mb-1.5 block text-sm font-medium text-slate-700">Return period (days)</label>
        <input id="return_period_days" name="return_period_days" type="number" min="0" max="365" value="{{ old('return_period_days', $product->return_period_days ?? 7) }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10">
        @error('return_period_days')<p data-wizard-error-step="5" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
      </div>
      <div class="sm:col-span-3">
        <label for="delivery_restrictions" class="mb-1.5 block text-sm font-medium text-slate-700">Delivery restrictions</label>
        <textarea id="delivery_restrictions" name="delivery_restrictions" rows="3" maxlength="2000" class="w-full resize-y rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/10" placeholder="Regions not served or special delivery notes.">{{ old('delivery_restrictions', $product->delivery_restrictions) }}</textarea>
      </div>
    </div>
  </section>

  <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4">
    <button type="button" id="wizardPrevious" class="rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Previous</button>
    <div class="flex flex-wrap gap-2">
      <button type="button" id="wizardNext" class="rounded-md bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Continue</button>
      <div id="wizardSubmitButtons" hidden class="flex flex-wrap gap-2">
        @if ($isAdminReview)
          <button type="submit" name="decision" value="save" class="rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Save changes</button>
          <button type="submit" name="decision" value="publish" class="rounded-md bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">Save &amp; publish</button>
        @elseif (!empty($isAdminCreate))
          <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">Save product</button>
        @else
          <button type="submit" class="rounded-md bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700">Submit for admin review</button>
        @endif
      </div>
    </div>
  </div>
</form>

<template id="variantTemplate">
  <article class="rounded-lg border border-slate-200 p-4" data-variant-row>
    <div class="mb-3 flex items-center justify-between">
      <h3 class="text-sm font-semibold text-slate-800">Variant <span data-variant-number></span></h3>
      <button type="button" data-remove-variant class="text-xs font-medium text-red-700 hover:text-red-900">Remove</button>
    </div>
    <div class="grid gap-4 sm:grid-cols-3">
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Attribute set</label><input name="variants[__INDEX__][attribute_set]" maxlength="120" placeholder="e.g. Size / Color" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Size</label><input name="variants[__INDEX__][size]" maxlength="60" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Color</label><input name="variants[__INDEX__][color]" maxlength="60" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Material</label><input name="variants[__INDEX__][material]" maxlength="60" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Other attribute</label><input name="variants[__INDEX__][custom_attribute]" maxlength="120" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Variant SKU *</label><input name="variants[__INDEX__][variant_sku]" required maxlength="80" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Variant price (₹)</label><input name="variants[__INDEX__][variant_price]" type="number" min="0.01" step="0.01" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Variant stock *</label><input name="variants[__INDEX__][variant_stock]" type="number" min="0" max="1000000" value="0" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Variant image</label><input name="variants[__INDEX__][variant_image]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-600"></div>
      <div><label class="mb-1 block text-xs font-medium text-slate-600">Variant status</label><select name="variants[__INDEX__][status]" required class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
    </div>
  </article>
</template>

@push('scripts')
<script>
(() => {
  const form = document.getElementById('productWizard');
  if (!form) return;

  const panels = [...form.querySelectorAll('[data-wizard-panel]')];
  const stepButtons = [...form.querySelectorAll('[data-wizard-step]')];
  const previous = document.getElementById('wizardPrevious');
  const next = document.getElementById('wizardNext');
  const submitButtons = document.getElementById('wizardSubmitButtons');
  const progress = document.getElementById('wizardProgress');
  const stepLabel = document.getElementById('wizardStepLabel');
  let activeStep = 0;

  const activateStep = (step) => {
    activeStep = Math.max(0, Math.min(step, panels.length - 1));
    panels.forEach((panel, index) => { panel.hidden = index !== activeStep; });
    stepButtons.forEach((button, index) => {
      const current = index === activeStep;
      const complete = index < activeStep;
      button.querySelector('[data-step-number]').className = `flex h-8 w-8 items-center justify-center rounded-full border text-xs font-semibold ${current ? 'border-orange-500 bg-orange-500 text-white' : complete ? 'border-orange-200 bg-orange-50 text-orange-700' : 'border-slate-300 bg-white text-slate-500'}`;
      button.querySelector('[data-step-label]').className = `text-[11px] font-medium sm:text-xs ${current ? 'text-slate-900' : 'text-slate-500'}`;
      if (current) button.setAttribute('aria-current', 'step');
      else button.removeAttribute('aria-current');
      button.disabled = index > activeStep;
    });
    previous.disabled = activeStep === 0;
    previous.classList.toggle('opacity-50', activeStep === 0);
    next.hidden = activeStep === panels.length - 1;
    submitButtons.hidden = activeStep !== panels.length - 1;
    progress.style.width = `${((activeStep + 1) / panels.length) * 100}%`;
    stepLabel.textContent = `Step ${activeStep + 1} of ${panels.length}`;
  };

  const validatePanel = () => {
    for (const field of panels[activeStep].querySelectorAll('input, select, textarea')) {
      if (!field.checkValidity()) {
        field.reportValidity();
        return false;
      }
    }
    return true;
  };

  next.addEventListener('click', () => {
    if (validatePanel()) activateStep(activeStep + 1);
  });
  previous.addEventListener('click', () => activateStep(activeStep - 1));
  stepButtons.forEach((button) => button.addEventListener('click', () => {
    const target = Number(button.dataset.wizardStep);
    if (target <= activeStep) activateStep(target);
  }));

  const nameInput = document.getElementById('name');
  const slugInput = document.getElementById('slug');
  let slugEdited = slugInput.value !== '';
  slugInput.addEventListener('input', () => { slugEdited = true; });
  nameInput.addEventListener('input', () => {
    if (slugEdited) return;
    slugInput.value = nameInput.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  });

  const category = document.getElementById('category_id');
  const sellingPrice = document.getElementById('selling_price');
  const commissionRate = document.getElementById('commissionRate');
  const commissionAmount = document.getElementById('commissionAmount');
  const updateCommission = () => {
    const rate = Number(category.selectedOptions[0]?.dataset.commissionRate || 0);
    const amount = Number(sellingPrice.value || 0) * rate / 100;
    commissionRate.textContent = rate.toFixed(2);
    commissionAmount.textContent = `₹${amount.toFixed(2)}`;
  };
  category.addEventListener('change', updateCommission);
  sellingPrice.addEventListener('input', updateCommission);
  updateCommission();

  const variantRows = document.getElementById('variantRows');
  const noVariants = document.getElementById('noVariantsMessage');
  const template = document.getElementById('variantTemplate');
  const refreshVariants = () => {
    const rows = [...variantRows.querySelectorAll('[data-variant-row]')];
    noVariants.hidden = rows.length > 0;
    rows.forEach((row, index) => row.querySelector('[data-variant-number]').textContent = String(index + 1));
  };
  document.getElementById('addVariantButton').addEventListener('click', () => {
    const index = Date.now() + Math.floor(Math.random() * 1000);
    variantRows.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, String(index)));
    refreshVariants();
  });
  variantRows.addEventListener('click', (event) => {
    const removeButton = event.target.closest('[data-remove-variant]');
    if (removeButton) {
      removeButton.closest('[data-variant-row]').remove();
      refreshVariants();
    }
  });
  refreshVariants();

  const firstError = form.querySelector('[data-wizard-error-step]');
  if (firstError) activateStep(Number(firstError.dataset.wizardErrorStep));
  else activateStep(0);
})();
</script>
@endpush
