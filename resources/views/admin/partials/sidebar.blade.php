    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#17243d] text-white transition-transform duration-200 lg:translate-x-0">
      <div class="flex h-24 items-center gap-3 border-b border-white/10 px-5">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-2xl font-bold">D</div>
        <div class="min-w-0 flex-1">
          <div class="text-2xl font-extrabold tracking-tight">Divya<span class="text-orange-400">Mart</span></div>
          <div class="text-[11px] tracking-wide text-slate-300">Shop Smart Live Better</div>
        </div>
        <button id="closeSidebarButton" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-300 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Close menu">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
      </div>

      <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5 text-sm [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        <a href="#dashboard" data-nav class="nav-link flex items-center gap-3 rounded-xl bg-orange-500 px-3 py-3 font-semibold text-white shadow-sm">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>Dashboard
        </a>
        <a href="#orders" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.8h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>Orders<span class="ml-auto rounded-full bg-red-500 px-2 py-0.5 text-xs font-bold">12</span></a>
        <a href="#products" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3.5 7.2 8.5 5 8.5-5M12 22V12"/></svg>Products<svg class="ml-auto h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 10 5 5 5-5"/></svg></a>
        <a href="#categories" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Categories</a>
        <a href="#customers" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5a3.5 3.5 0 0 1 0 7m2 2a5.5 5.5 0 0 1 3.5 5"/></svg>Customers</a>
        <a href="#coupons" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4z"/><path d="M13 5v2m0 4v2m0 4v2"/></svg>Coupons</a>
        <a href="#offers" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 11 18-7v16L3 13zM3 11v2m4 2 2 6h4l-2-5"/></svg>Offers</a>
        <a href="#transactions" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20m-15 5h4"/></svg>Transactions</a>
        <a href="#reports" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V10m5 10V4m5 16v-7m5 7V7m-17 15h20"/></svg>Reports<svg class="ml-auto h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 10 5 5 5-5"/></svg></a>
        <a href="#settings" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.8 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.8-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.8-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.8 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2z"/></svg>Settings<svg class="ml-auto h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 10 5 5 5-5"/></svg></a>
        <a href="#appearance" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3a9 9 0 1 0 0 18h1a2 2 0 0 0 1.5-3.3 1.5 1.5 0 0 1 1.2-2.5H18a3 3 0 0 0 3-3c0-5.1-4-9.2-9-9.2z"/><circle cx="7.5" cy="10" r="1"/><circle cx="11" cy="6.8" r="1"/><circle cx="16" cy="8" r="1"/></svg>Appearance</a>
        <a href="#support" data-nav class="nav-link flex items-center gap-3 rounded-xl px-3 py-3 text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H2v4h4v-4zm16 0h2v4h-4v-4zM8 20h8"/></svg>Support</a>
      </nav>
      <div class="border-t border-white/10 p-3">
        <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
          @csrf
          <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm text-slate-200 hover:bg-white/10"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>Logout</button>
        </form>
      </div>
    </aside>
