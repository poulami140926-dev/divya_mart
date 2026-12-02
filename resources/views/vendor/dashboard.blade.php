@extends('vendor.layouts.app')

@section('title', 'DivyaMart Vendor Portal')

@section('content')
      <main id="dashboard" class="mx-auto max-w-[1600px] space-y-5 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-7">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div><h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Vendor Dashboard</h1><p class="mt-1 text-sm text-slate-500 sm:text-base">Good morning, Rahul! Here’s your store at a glance.</p></div>
          <label class="flex items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm sm:self-auto">
            <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            <select id="dateRange" class="cursor-pointer bg-transparent outline-none"><option>Last 30 Days</option><option>Last 7 Days</option><option>Last 90 Days</option><option>This Year</option></select>
          </label>
        </div>

        <!-- Summary cards -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
          <article class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="absolute inset-y-0 left-0 w-1 bg-orange-500"></div><div class="flex items-center gap-4 pl-1"><div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-600"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.8h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg></div><div class="min-w-0"><p class="text-sm text-slate-500">New Orders</p><p class="mt-0.5 text-2xl font-bold tracking-tight">148</p><p class="mt-1 text-xs text-slate-500"><span class="font-semibold text-emerald-600">↑ 12%</span> vs last month</p></div></div></article>
          <article class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="absolute inset-y-0 left-0 w-1 bg-blue-600"></div><div class="flex items-center gap-4 pl-1"><div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3.5 7.2 8.5 5 8.5-5M12 22V12"/></svg></div><div class="min-w-0"><p class="text-sm text-slate-500">My Products</p><p class="mt-0.5 text-2xl font-bold tracking-tight">86</p><p class="mt-1 text-xs text-slate-500"><span class="font-semibold text-emerald-600">↑ 8%</span> vs last month</p></div></div></article>
          <article class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="absolute inset-y-0 left-0 w-1 bg-emerald-500"></div><div class="flex items-center gap-4 pl-1"><div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5a3.5 3.5 0 0 1 0 7m2 2a5.5 5.5 0 0 1 3.5 5"/></svg></div><div class="min-w-0"><p class="text-sm text-slate-500">Store Visitors</p><p class="mt-0.5 text-2xl font-bold tracking-tight">3,420</p><p class="mt-1 text-xs text-slate-500"><span class="font-semibold text-emerald-600">↑ 14%</span> vs last month</p></div></div></article>
          <article class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="absolute inset-y-0 left-0 w-1 bg-purple-600"></div><div class="flex items-center gap-4 pl-1"><div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-purple-700"><span class="text-3xl font-semibold">₹</span></div><div class="min-w-0"><p class="text-sm text-slate-500">Total Earnings</p><p class="mt-0.5 text-2xl font-bold tracking-tight">₹2,48,650</p><p class="mt-1 text-xs text-slate-500"><span class="font-semibold text-emerald-600">↑ 16%</span> vs last month</p></div></div></article>
        </section>

        <!-- Vendor inventory reminder -->
        <section class="grid grid-cols-1 gap-3 sm:grid-cols-3">
          <div class="flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
            <div><p class="text-xs font-medium text-amber-800">Low stock items</p><p class="mt-0.5 text-xl font-bold text-amber-900">7 products</p></div>
            <span class="rounded-lg bg-white px-2.5 py-1.5 text-xs font-semibold text-amber-800">Restock</span>
          </div>
          <div class="flex items-center justify-between rounded-xl border border-blue-200 bg-blue-50 px-4 py-3">
            <div><p class="text-xs font-medium text-blue-800">Orders awaiting action</p><p class="mt-0.5 text-xl font-bold text-blue-900">12 orders</p></div>
            <span class="rounded-lg bg-white px-2.5 py-1.5 text-xs font-semibold text-blue-800">Review</span>
          </div>
          <div class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
            <div><p class="text-xs font-medium text-emerald-800">Next payout</p><p class="mt-0.5 text-xl font-bold text-emerald-900">₹18,450</p></div>
            <span class="rounded-lg bg-white px-2.5 py-1.5 text-xs font-semibold text-emerald-800">Dec 05</span>
          </div>
        </section>

        <!-- Charts -->
        <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
          <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 xl:col-span-8">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
              <h2 class="flex items-center gap-2 text-base font-bold"><svg class="h-5 w-5 text-orange-500" viewBox="0 0 24 24" fill="currentColor"><path d="M3 13h5v8H3zm7-6h5v14h-5zm7-5h5v19h-5z"/></svg>My Store Sales</h2>
              <div class="flex rounded-lg bg-slate-100 p-1 text-xs font-semibold">
                <button data-period="7" class="period-btn rounded-md px-3 py-1.5 text-slate-600">7D</button><button data-period="30" class="period-btn rounded-md bg-orange-100 px-3 py-1.5 text-orange-700">30D</button><button data-period="90" class="period-btn rounded-md px-3 py-1.5 text-slate-600">90D</button>
              </div>
            </div>
            <div class="h-56 sm:h-64"><canvas id="salesChart" aria-label="Sales overview chart"></canvas></div>
          </article>

          <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 xl:col-span-4">
            <h2 class="text-base font-bold">Fulfilment Status</h2>
            <div class="flex flex-col items-center justify-center gap-5 py-5 sm:flex-row xl:flex-col 2xl:flex-row">
              <div class="relative h-40 w-40 shrink-0">
                <canvas id="statusChart"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center"><span class="text-2xl font-bold">148</span><span class="text-xs text-slate-500">New Orders</span></div>
              </div>
              <div class="space-y-3 text-sm">
                <div class="flex items-start gap-2"><span class="mt-1 h-3 w-3 rounded-full bg-orange-500"></span><div><p class="font-medium">Completed</p><p class="text-slate-500">68%</p></div></div>
                <div class="flex items-start gap-2"><span class="mt-1 h-3 w-3 rounded-full bg-blue-500"></span><div><p class="font-medium">To Process</p><p class="text-slate-500">18%</p></div></div>
                <div class="flex items-start gap-2"><span class="mt-1 h-3 w-3 rounded-full bg-emerald-500"></span><div><p class="font-medium">Cancelled</p><p class="text-slate-500">14%</p></div></div>
              </div>
            </div>
          </article>
        </section>

        <!-- Recent orders and store promo -->
        <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
          <article id="orders" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-8">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-4 sm:px-5">
              <h2 class="flex items-center gap-2 text-base font-bold"><svg class="h-5 w-5 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.8h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>Orders to Fulfil</h2>
              <a href="#orders" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Manage Orders <span aria-hidden="true">→</span></a>
            </div>
            <div class="overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
              <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-100 text-xs font-semibold uppercase tracking-wide text-slate-600"><tr><th class="px-5 py-3">Order ID</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Order Value</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Date</th></tr></thead>
                <tbody id="ordersTable" class="divide-y divide-slate-100">
                  <tr class="hover:bg-slate-50"><td class="px-5 py-3 font-semibold">#DM20841</td><td class="px-5 py-3">Ananya Das</td><td class="px-5 py-3 font-medium">₹8,490</td><td class="px-5 py-3"><span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Shipped</span></td><td class="px-5 py-3 whitespace-nowrap text-slate-500">Dec 02, 2026 11:20 AM</td></tr>
                  <tr class="hover:bg-slate-50"><td class="px-5 py-3 font-semibold">#DM20840</td><td class="px-5 py-3">Arjun Mehta</td><td class="px-5 py-3 font-medium">₹3,299</td><td class="px-5 py-3"><span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Pack Order</span></td><td class="px-5 py-3 whitespace-nowrap text-slate-500">Dec 02, 2026 10:45 AM</td></tr>
                  <tr class="hover:bg-slate-50"><td class="px-5 py-3 font-semibold">#DM20839</td><td class="px-5 py-3">Neha Roy</td><td class="px-5 py-3 font-medium">₹5,999</td><td class="px-5 py-3"><span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-700">Awaiting Pickup</span></td><td class="px-5 py-3 whitespace-nowrap text-slate-500">Dec 02, 2026 09:50 AM</td></tr>
                  <tr class="hover:bg-slate-50"><td class="px-5 py-3 font-semibold">#DM20838</td><td class="px-5 py-3">Vikram Shah</td><td class="px-5 py-3 font-medium">₹12,499</td><td class="px-5 py-3"><span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Completed</span></td><td class="px-5 py-3 whitespace-nowrap text-slate-500">Dec 02, 2026 09:30 AM</td></tr>
                </tbody>
              </table>
              <p id="noOrders" class="hidden px-5 py-8 text-center text-sm text-slate-500">No matching orders found.</p>
            </div>
          </article>

          <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-4">
            <div class="h-36 bg-slate-100">
              <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1000&q=80" alt="Retail products arranged on store shelves" class="h-full w-full object-cover" />
            </div>
            <div class="p-5">
              <p class="text-xs font-semibold uppercase tracking-wider text-orange-600">Vendor workspace</p>
              <h2 class="mt-1 text-lg font-bold leading-snug">Keep Your Store<br />Running Smoothly</h2>
              <p class="mt-2 text-sm leading-relaxed text-slate-500">Track stock, process customer orders and monitor your payouts from one place.</p>
              <a href="#products" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Manage Inventory <span aria-hidden="true">→</span></a>
            </div>
          </article>
        </section>
        <p class="pb-2 text-center text-xs text-slate-400">© 2026 DivyaMart. All rights reserved.</p>
      </main>
@endsection

@push('scripts')
  <script>
    // Mobile navigation drawer
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const menuButton = document.getElementById('menuButton');
    function openSidebar() { sidebar.classList.remove('-translate-x-full'); backdrop.classList.remove('hidden'); }
    function closeSidebar() { sidebar.classList.add('-translate-x-full'); backdrop.classList.add('hidden'); }
    menuButton.addEventListener('click', openSidebar);
    document.getElementById('bottomMenuButton').addEventListener('click', openSidebar);
    document.getElementById('closeSidebarButton').addEventListener('click', closeSidebar);
    backdrop.addEventListener('click', closeSidebar);
    document.querySelectorAll('[data-nav]').forEach(link => link.addEventListener('click', () => {
      document.querySelectorAll('[data-nav]').forEach(item => item.classList.remove('bg-orange-500', 'font-semibold', 'text-white'));
      link.classList.add('bg-orange-500', 'font-semibold', 'text-white');
      closeSidebar();
    }));
    document.querySelectorAll('[data-bottom-nav]').forEach(link => link.addEventListener('click', () => {
      document.querySelectorAll('[data-bottom-nav]').forEach(item => {
        item.classList.remove('text-orange-600');
        item.classList.add('text-slate-500');
      });
      link.classList.remove('text-slate-500');
      link.classList.add('text-orange-600');
    }));

    // Search filters the visible recent-order rows
    const searchInput = document.getElementById('globalSearch');
    const orderRows = [...document.querySelectorAll('#ordersTable tr')];
    const noOrders = document.getElementById('noOrders');
    searchInput.addEventListener('input', () => {
      const query = searchInput.value.trim().toLowerCase();
      let visible = 0;
      orderRows.forEach(row => {
        const match = row.innerText.toLowerCase().includes(query);
        row.classList.toggle('hidden', !match);
        if (match) visible++;
      });
      noOrders.classList.toggle('hidden', visible !== 0);
    });

    // Notification demo
    document.getElementById('notificationButton').addEventListener('click', () => {
      const count = document.getElementById('notificationCount');
      count.classList.add('hidden');
      alert('You are all caught up!');
    });

    // Sales chart
    const chartLabels = {
      7: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
      30: ['Nov 03', 'Nov 07', 'Nov 10', 'Nov 13', 'Nov 17', 'Nov 20', 'Nov 24', 'Nov 27', 'Nov 30'],
      90: ['Sep 01', 'Sep 12', 'Sep 23', 'Oct 04', 'Oct 15', 'Oct 26', 'Nov 06', 'Nov 17', 'Nov 30']
    };
    const chartValues = {
      7: [34, 52, 45, 70, 61, 88, 96],
      30: [38, 65, 49, 88, 56, 76, 50, 92, 126],
      90: [42, 58, 49, 75, 68, 83, 72, 108, 126]
    };
    const salesCanvas = document.getElementById('salesChart');
    const salesChart = new Chart(salesCanvas, {
      type: 'line',
      data: { labels: chartLabels[30], datasets: [{ data: chartValues[30], borderColor: '#f97316', backgroundColor: 'rgba(249,115,22,0.12)', fill: true, tension: 0.18, borderWidth: 3, pointRadius: 3, pointHoverRadius: 5, pointBackgroundColor: '#fff', pointBorderColor: '#f97316', pointBorderWidth: 2 }] },
      options: {
        maintainAspectRatio: false, responsive: true,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => ' Sales: ₹' + context.parsed.y.toLocaleString('en-IN') + 'K' } } },
        scales: {
          x: { grid: { color: '#e8edf3' }, ticks: { color: '#475569', maxRotation: 0, autoSkip: true } },
          y: { beginAtZero: true, grid: { color: '#e8edf3' }, ticks: { color: '#475569', callback: value => value === 0 ? '0' : value + 'K' } }
        }
      }
    });
    document.querySelectorAll('.period-btn').forEach(button => button.addEventListener('click', () => {
      const period = button.dataset.period;
      document.querySelectorAll('.period-btn').forEach(item => item.className = 'period-btn rounded-md px-3 py-1.5 text-slate-600');
      button.className = 'period-btn rounded-md bg-orange-100 px-3 py-1.5 text-orange-700';
      salesChart.data.labels = chartLabels[period];
      salesChart.data.datasets[0].data = chartValues[period];
      salesChart.update();
    }));

    // Order status doughnut chart
    new Chart(document.getElementById('statusChart'), {
      type: 'doughnut',
      data: { labels: ['Completed', 'To Process', 'Cancelled'], datasets: [{ data: [68, 18, 14], backgroundColor: ['#f97316', '#3b82f6', '#10b981'], borderColor: '#fff', borderWidth: 2, hoverOffset: 3 }] },
      options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => ` ${context.label}: ${context.parsed}%` } } } }
    });

    // Date selector updates the chart period for a useful demo interaction
    document.getElementById('dateRange').addEventListener('change', event => {
      const value = event.target.value;
      const period = value === 'Last 7 Days' ? '7' : value === 'Last 90 Days' || value === 'This Year' ? '90' : '30';
      document.querySelector(`[data-period="${period}"]`).click();
    });
  </script>
@endpush
