    <!-- Mobile bottom navigation -->
    <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white px-2 pb-[env(safe-area-inset-bottom)] pt-2 shadow-[0_-4px_16px_rgba(15,23,42,0.06)] lg:hidden" aria-label="Mobile navigation">
      <a href="#dashboard" data-bottom-nav class="flex flex-col items-center gap-1 rounded-lg px-1 py-1.5 text-orange-600">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
        <span class="text-[10px] font-semibold">Overview</span>
      </a>
      <a href="#orders" data-bottom-nav class="flex flex-col items-center gap-1 rounded-lg px-1 py-1.5 text-slate-500 hover:text-orange-600">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.8h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
        <span class="text-[10px] font-medium">Orders</span>
      </a>
      <a href="#products" data-bottom-nav class="flex flex-col items-center gap-1 rounded-lg px-1 py-1.5 text-slate-500 hover:text-orange-600">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3.5 7.2 8.5 5 8.5-5M12 22V12"/></svg>
        <span class="text-[10px] font-medium">Inventory</span>
      </a>
      <button id="bottomMenuButton" class="flex flex-col items-center gap-1 rounded-lg px-1 py-1.5 text-slate-500 hover:text-orange-600">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        <span class="text-[10px] font-medium">Menu</span>
      </button>
    </nav>
