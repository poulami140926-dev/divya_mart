      <header class="sticky top-0 z-30 flex h-[68px] items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
          <button id="menuButton" class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <button class="hidden rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:block" aria-label="Toggle sidebar">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <div class="relative hidden w-full max-w-md sm:block">
            <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <input id="globalSearch" type="search" placeholder="Search orders, products, customers..." class="w-full rounded-xl border-0 bg-slate-100 py-2.5 pl-10 pr-4 text-sm outline-none ring-1 ring-transparent placeholder:text-slate-400 focus:bg-white focus:ring-orange-300" />
          </div>
        </div>
        <div class="flex items-center gap-3 sm:gap-5">
          <button id="notificationButton" class="relative rounded-lg p-2 text-slate-700 hover:bg-slate-100" aria-label="Notifications">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
            <span id="notificationCount" class="absolute right-0 top-0 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">3</span>
          </button>
          <button class="flex items-center gap-2 rounded-lg py-1 pl-1 pr-0.5 hover:bg-slate-50">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#17243d] text-sm font-semibold text-white">A</span>
            <span class="hidden text-sm font-semibold sm:block">Admin</span>
            <svg class="hidden h-4 w-4 text-slate-500 sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7 10 5 5 5-5"/></svg>
          </button>
        </div>
      </header>
