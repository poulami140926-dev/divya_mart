<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-white/10 bg-[#17243d] text-white transition-transform duration-200 lg:translate-x-0">
  <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-orange-500 text-xl font-bold">D</div>
    <div class="min-w-0 flex-1">
      <div class="text-xl font-bold tracking-tight">Divya<span class="text-orange-400">Mart</span></div>
      <div class="mt-0.5 text-[10px] tracking-wide text-slate-300">ADMINISTRATION</div>
    </div>
    <button id="closeSidebarButton" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-slate-300 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Close menu">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg>
    </button>
  </div>

  <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5 text-sm">
    <div>
      <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Workspace</p>
      <div class="space-y-0.5">
        <a href="{{ route('admin.dashboard') }}" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-orange-400 bg-white/10 px-3 py-2.5 font-medium text-white">
          <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>Dashboard
        </a>
        <a href="#orders" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.8h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg><span>Orders</span><span class="ml-auto text-xs text-slate-300">12</span></a>
        <details class="group" {{ request()->routeIs('admin.categories.*', 'admin.category-requests.*', 'admin.products.*') ? 'open' : '' }}>
          <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md border-l-2 px-3 py-2.5 transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.categories.*', 'admin.category-requests.*', 'admin.products.*') ? 'border-orange-400 bg-white/10 font-medium text-white' : 'border-transparent text-slate-300' }}">
            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3.5 7.2 8.5 5 8.5-5M12 22V12"/></svg>
            <span class="flex-1">Products</span>
            <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
          </summary>
          <div class="ml-5 mt-1 space-y-0.5 border-l border-white/10 pl-3">
            <a href="{{ route('admin.products.index') }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.products.*') ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>Product list &amp; submissions</a>
            <a href="{{ route('admin.products.create') }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.products.create') ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.products.create')) aria-current="page" @endif>Add product</a>
            <a href="{{ route('admin.categories.index', ['type' => 'subcategory']) }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.categories.index') && request('type') === 'subcategory' ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.categories.index') && request('type') === 'subcategory') aria-current="page" @endif>Subcategory</a>
            <a href="{{ route('admin.categories.index', ['type' => 'category']) }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.categories.index') && request('type') === 'category' ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.categories.index') && request('type') === 'category') aria-current="page" @endif>Category</a>
            <a href="{{ route('admin.category-requests.index') }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.category-requests.*') ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.category-requests.*')) aria-current="page" @endif>Category requests</a>
          </div>
        </details>
        <a href="{{ route('admin.seller-applications') }}" class="flex items-center gap-3 rounded-md border-l-2 px-3 py-2.5 transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.seller-applications*') ? 'border-orange-400 bg-white/10 font-medium text-white' : 'border-transparent text-slate-300' }}">
          <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01M16 13v.01M16 16v.01M16 19v.01"/></svg>
          <span>Seller requests</span>
          @if (($pendingSellerApplicationsCount ?? 0) > 0)
            <span class="ml-auto text-xs text-slate-300">{{ $pendingSellerApplicationsCount }}</span>
          @endif
        </a>
        <a href="#customers" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5a3.5 3.5 0 0 1 0 7m2 2a5.5 5.5 0 0 1 3.5 5"/></svg>Customers</a>
      </div>
    </div>
    <div>
      <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Growth &amp; finance</p>
      <div class="space-y-0.5">
        <a href="#coupons" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4z"/><path d="M13 5v2m0 4v2m0 4v2"/></svg>Coupons</a>
        <a href="#offers" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 11 18-7v16L3 13zM3 11v2m4 2 2 6h4l-2-5"/></svg>Offers</a>
        <a href="#transactions" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20m-15 5h4"/></svg>Transactions</a>
        <a href="{{ route('admin.commissions.index') }}" class="flex items-center gap-3 rounded-md border-l-2 px-3 py-2.5 transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.commissions.*') ? 'border-orange-400 bg-white/10 font-medium text-white' : 'border-transparent text-slate-300' }}" @if (request()->routeIs('admin.commissions.*')) aria-current="page" @endif>
          <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2v20m5-16H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          <span>Commissions</span>
        </a>
        <a href="#reports" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V10m5 10V4m5 16v-7m5 7V7m-17 15h20"/></svg>Reports</a>
      </div>
    </div>
    <div>
      <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Preferences</p>
      <div class="space-y-0.5">
        <details class="group" {{ request()->routeIs('admin.web-settings.*') ? 'open' : '' }}>
          <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md border-l-2 px-3 py-2.5 transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.web-settings.*') ? 'border-orange-400 bg-white/10 font-medium text-white' : 'border-transparent text-slate-300' }}">
            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4v5m8-5v5"/></svg>
            <span class="flex-1">Web settings</span>
            <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
          </summary>
          <div class="ml-5 mt-1 space-y-0.5 border-l border-white/10 pl-3">
            <a href="{{ route('admin.web-settings.banners.index') }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.web-settings.banners.*') ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.web-settings.banners.*')) aria-current="page" @endif>Home banners</a>
            <a href="{{ route('admin.web-settings.promotions.index') }}" class="block rounded-md px-3 py-2 text-sm transition hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.web-settings.promotions.*') ? 'bg-white/10 font-medium text-white' : 'text-slate-300' }}" @if (request()->routeIs('admin.web-settings.promotions.*')) aria-current="page" @endif>Offers &amp; promotions</a>
          </div>
        </details>
        <a href="#settings" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.8 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.8-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.8-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.8 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2z"/></svg>Settings</a>
        <a href="#support" data-nav class="nav-link flex items-center gap-3 rounded-md border-l-2 border-transparent px-3 py-2.5 text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H2v4h4v-4zm16 0h2v4h-4v-4zM8 20h8"/></svg>Support</a>
      </div>
    </div>
  </nav>

  <div class="border-t border-white/10 p-3">
    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
      @csrf
      <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>Sign out</button>
    </form>
  </div>
</aside>
