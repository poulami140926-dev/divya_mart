<header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-slate-200 bg-white px-3 sm:px-5 lg:px-6">
  <div class="flex min-w-0 flex-1 items-center gap-2 sm:gap-3">
    <button id="menuButton" class="rounded-md p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Open menu" aria-expanded="false">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <button id="sidebarToggleButton" class="hidden rounded-md p-2 text-slate-600 hover:bg-slate-100 lg:block" aria-label="Hide sidebar" aria-expanded="true">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <label class="relative hidden w-full max-w-sm sm:block">
      <span class="sr-only">Search recent orders</span>
      <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
      <input id="globalSearch" type="search" placeholder="Search recent orders" class="w-full rounded-md border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:ring-2 focus:ring-orange-500/10" />
    </label>
  </div>
  <div class="ml-3 flex shrink-0 items-center gap-2 sm:gap-4">
    <button id="notificationButton" class="relative rounded-md p-2 text-slate-600 hover:bg-slate-100" aria-label="Notifications (3 unread)">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
      <span id="notificationCount" class="absolute right-1 top-1 h-2 w-2 rounded-full bg-orange-500"></span>
    </button>
    <div class="flex items-center gap-2 border-l border-slate-200 pl-3 sm:pl-4">
      <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#17243d] text-xs font-semibold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
      <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ auth()->user()->name }}</span>
    </div>
    <form method="POST" action="{{ route('seller.logout') }}">
      @csrf
      <button type="submit" class="rounded-md border border-slate-200 px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-orange-300 hover:text-orange-700">Sign out</button>
    </form>
  </div>
</header>
