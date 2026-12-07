@extends('vendor.layouts.app')

@section('title', 'DivyaMart Vendor Portal')

@section('content')
<main id="dashboard" class="mx-auto max-w-[1600px] space-y-4 p-4 pb-24 sm:p-6 sm:pb-24">
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Vendor dashboard</h1>
      <p class="mt-1 text-sm text-slate-500">Welcome, {{ auth()->user()->name }}. Here’s your store at a glance.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <label class="flex h-9 items-center rounded-md border border-slate-300 bg-white px-3 text-sm text-slate-700 focus-within:border-orange-400">
        <span class="sr-only">Select reporting period</span>
        <select id="dateRange" class="max-w-[150px] cursor-pointer bg-transparent outline-none"><option>Last 30 Days</option><option>Last 7 Days</option><option>Last 90 Days</option><option>This Year</option></select>
      </label>
      <a href="{{ route('vendor.products.index') }}" class="inline-flex h-9 items-center rounded-md border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 hover:border-orange-400 hover:text-orange-700">Manage inventory</a>
      <a href="{{ route('vendor.products.create') }}" class="inline-flex h-9 items-center gap-2 rounded-md bg-orange-600 px-3 text-sm font-semibold text-white hover:bg-orange-700">
        <span aria-hidden="true">+</span> Add product
      </a>
    </div>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif

  <section aria-label="Store performance" class="grid grid-cols-2 divide-x divide-y divide-slate-200 overflow-hidden rounded-md border border-slate-200 bg-white sm:grid-cols-4 sm:divide-y-0">
    <article class="px-4 py-3.5">
      <p class="text-xs font-medium text-slate-500">New orders</p>
      <p class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">148</p>
      <p class="mt-1 text-xs text-slate-500"><span class="font-medium text-emerald-700">12% up</span> on last month</p>
    </article>
    <article class="px-4 py-3.5">
      <p class="text-xs font-medium text-slate-500">Products</p>
      <p class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">{{ $products->count() }}</p>
      <p class="mt-1 text-xs text-slate-500">In your assigned category</p>
    </article>
    <article class="px-4 py-3.5">
      <p class="text-xs font-medium text-slate-500">Store visitors</p>
      <p class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">3,420</p>
      <p class="mt-1 text-xs text-slate-500"><span class="font-medium text-emerald-700">14% up</span> on last month</p>
    </article>
    <article class="px-4 py-3.5">
      <p class="text-xs font-medium text-slate-500">Total earnings</p>
      <p class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">₹2,48,650</p>
      <p class="mt-1 text-xs text-slate-500"><span class="font-medium text-emerald-700">16% up</span> on last month</p>
    </article>
  </section>

  <section id="products" class="overflow-hidden rounded-md border border-slate-200 bg-white" aria-labelledby="productsHeading">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-4 py-3.5 sm:px-5">
      <div>
        <h2 id="productsHeading" class="text-sm font-semibold text-slate-900">Your products</h2>
        <p class="mt-1 text-xs text-slate-500">Listings are restricted to {{ auth()->user()->seller->primary_category }}.</p>
      </div>
      <a href="{{ route('vendor.products.create') }}" class="inline-flex items-center gap-2 rounded-md border border-orange-200 bg-orange-50 px-3 py-2 text-sm font-semibold text-orange-800 hover:bg-orange-100">
        <span aria-hidden="true">+</span> Add product
      </a>
    </div>
    @if ($products->isEmpty())
      <div class="px-5 py-12 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3.5 7.2 8.5 5 8.5-5M12 22V12"/></svg>
        </div>
        <h3 class="mt-3 text-sm font-semibold text-slate-900">Your inventory is ready for its first product</h3>
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Add a listing in your approved category to start building your store.</p>
        <a href="{{ route('vendor.products.create') }}" class="mt-4 inline-flex items-center rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Add your first product</a>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
          <caption class="sr-only">Your products and inventory</caption>
          <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
            <tr>
              <th scope="col" class="px-4 py-3 sm:px-5">Product</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Category</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Price</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Available</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Status</th>
              <th scope="col" class="px-4 py-3 sm:px-5">Added</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($products as $product)
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 sm:px-5">
                  <div class="flex items-center gap-3">
                    @if ($product->image_path)
                      <img src="{{ Storage::disk('public')->url($product->image_path) }}" alt="" class="h-10 w-10 rounded-md border border-slate-200 object-cover">
                    @else
                      <span class="flex h-10 w-10 items-center justify-center rounded-md bg-slate-100 text-slate-400" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                      </span>
                    @endif
                    <span class="font-medium text-slate-900">{{ $product->name }}</span>
                  </div>
                </td>
                <td class="px-4 py-3 text-slate-600 sm:px-5">{{ $product->category->name }}</td>
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹{{ number_format((float) $product->price, 2) }}</td>
                <td class="px-4 py-3 text-slate-600 sm:px-5">{{ number_format($product->available_stock ?? $product->stock) }}</td>
                <td class="px-4 py-3 sm:px-5"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($product->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $product->status === 'approved' ? 'Published' : ucfirst($product->status) }}</span></td>
                <td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">{{ $product->created_at->format('d M Y') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

  <section class="overflow-hidden rounded-md border border-slate-200 bg-white" aria-labelledby="attentionHeading">
    <div class="border-b border-slate-200 px-4 py-2.5 sm:px-5">
      <h2 id="attentionHeading" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Needs attention</h2>
    </div>
    <div class="grid grid-cols-1 divide-y divide-slate-200 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
      <div class="flex items-center justify-between gap-3 px-4 py-3 sm:px-5">
        <div><p class="text-xs text-slate-500">Low stock</p><p class="mt-0.5 text-sm font-semibold text-slate-900">7 products</p></div>
        <a href="#products" class="text-xs font-semibold text-orange-700 hover:text-orange-800">Restock</a>
      </div>
      <div class="flex items-center justify-between gap-3 px-4 py-3 sm:px-5">
        <div><p class="text-xs text-slate-500">Orders awaiting action</p><p class="mt-0.5 text-sm font-semibold text-slate-900">12 orders</p></div>
        <a href="#orders" class="text-xs font-semibold text-orange-700 hover:text-orange-800">Review</a>
      </div>
      <div class="flex items-center justify-between gap-3 px-4 py-3 sm:px-5">
        <div><p class="text-xs text-slate-500">Next payout</p><p class="mt-0.5 text-sm font-semibold text-slate-900">₹18,450</p></div>
        <span class="text-xs text-slate-500">Dec 05</span>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 gap-4 xl:grid-cols-12" aria-label="Sales and fulfilment">
    <article class="rounded-md border border-slate-200 bg-white p-4 sm:p-5 xl:col-span-8">
      <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
        <div>
          <h2 class="text-sm font-semibold text-slate-900">Store sales</h2>
          <p class="mt-1 text-xs text-slate-500">Sales over the selected reporting period</p>
        </div>
        <div class="flex items-center gap-1 border-b border-slate-200 text-xs font-medium" aria-label="Chart range">
          <button data-period="7" class="period-btn border-b-2 border-transparent px-2.5 py-1.5 text-slate-500 hover:text-slate-900">7D</button>
          <button data-period="30" aria-pressed="true" class="period-btn border-b-2 border-orange-500 px-2.5 py-1.5 text-orange-700">30D</button>
          <button data-period="90" class="period-btn border-b-2 border-transparent px-2.5 py-1.5 text-slate-500 hover:text-slate-900">90D</button>
        </div>
      </div>
      <div class="h-56 sm:h-60"><canvas id="salesChart" aria-label="Sales overview chart" role="img"></canvas></div>
    </article>

    <article class="rounded-md border border-slate-200 bg-white p-4 sm:p-5 xl:col-span-4">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 class="text-sm font-semibold text-slate-900">Fulfilment status</h2>
          <p class="mt-1 text-xs text-slate-500">148 recent orders</p>
        </div>
        <a href="#orders" class="text-xs font-semibold text-orange-700 hover:text-orange-800">Manage orders</a>
      </div>
      <div class="mt-5 flex h-2 overflow-hidden rounded-sm bg-slate-100" role="img" aria-label="68 percent completed, 18 percent to process, 14 percent cancelled">
        <span class="bg-orange-500" style="width: 68%"></span>
        <span class="bg-amber-400" style="width: 18%"></span>
        <span class="bg-slate-400" style="width: 14%"></span>
      </div>
      <dl class="mt-5 space-y-3 text-sm">
        <div class="flex items-center justify-between"><dt class="flex items-center gap-2 text-slate-600"><span class="h-2 w-2 rounded-full bg-orange-500"></span>Completed</dt><dd class="font-medium text-slate-900">68%</dd></div>
        <div class="flex items-center justify-between"><dt class="flex items-center gap-2 text-slate-600"><span class="h-2 w-2 rounded-full bg-amber-400"></span>To process</dt><dd class="font-medium text-slate-900">18%</dd></div>
        <div class="flex items-center justify-between"><dt class="flex items-center gap-2 text-slate-600"><span class="h-2 w-2 rounded-full bg-slate-400"></span>Cancelled</dt><dd class="font-medium text-slate-900">14%</dd></div>
      </dl>
    </article>
  </section>

  <section id="orders" class="overflow-hidden rounded-md border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3.5 sm:px-5">
      <div class="min-w-0">
        <h2 class="text-sm font-semibold text-slate-900">Orders to fulfil</h2>
        <p class="mt-1 text-xs text-slate-500">Orders that may need your attention</p>
        <label class="relative mt-2 block sm:hidden">
          <span class="sr-only">Search recent orders</span>
          <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
          <input id="mobileOrderSearch" type="search" placeholder="Search recent orders" class="w-full rounded-md border border-slate-200 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-500/10" />
        </label>
      </div>
      <a href="#orders" class="text-sm font-semibold text-orange-700 hover:text-orange-800">Manage orders</a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[680px] text-left text-sm">
        <caption class="sr-only">Orders to fulfil with customer, value, status and date</caption>
        <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
          <tr><th scope="col" class="px-4 py-2.5 sm:px-5">Order</th><th scope="col" class="px-4 py-2.5 sm:px-5">Customer</th><th scope="col" class="px-4 py-2.5 sm:px-5">Order value</th><th scope="col" class="px-4 py-2.5 sm:px-5">Status</th><th scope="col" class="px-4 py-2.5 sm:px-5">Date</th></tr>
        </thead>
        <tbody id="ordersTable" class="divide-y divide-slate-100">
          <tr class="hover:bg-slate-50"><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">#DM20841</td><td class="px-4 py-3 text-slate-700 sm:px-5">Ananya Das</td><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹8,490</td><td class="px-4 py-3 text-slate-600 sm:px-5"><span class="mr-2 inline-block h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Shipped</td><td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">Dec 02, 2026 11:20 AM</td></tr>
          <tr class="hover:bg-slate-50"><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">#DM20840</td><td class="px-4 py-3 text-slate-700 sm:px-5">Arjun Mehta</td><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹3,299</td><td class="px-4 py-3 text-slate-600 sm:px-5"><span class="mr-2 inline-block h-1.5 w-1.5 rounded-full bg-blue-600"></span>Pack order</td><td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">Dec 02, 2026 10:45 AM</td></tr>
          <tr class="hover:bg-slate-50"><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">#DM20839</td><td class="px-4 py-3 text-slate-700 sm:px-5">Neha Roy</td><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹5,999</td><td class="px-4 py-3 text-slate-600 sm:px-5"><span class="mr-2 inline-block h-1.5 w-1.5 rounded-full bg-orange-500"></span>Awaiting pickup</td><td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">Dec 02, 2026 09:50 AM</td></tr>
          <tr class="hover:bg-slate-50"><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">#DM20838</td><td class="px-4 py-3 text-slate-700 sm:px-5">Vikram Shah</td><td class="px-4 py-3 font-medium text-slate-900 sm:px-5">₹12,499</td><td class="px-4 py-3 text-slate-600 sm:px-5"><span class="mr-2 inline-block h-1.5 w-1.5 rounded-full bg-emerald-600"></span>Completed</td><td class="whitespace-nowrap px-4 py-3 text-slate-500 sm:px-5">Dec 02, 2026 09:30 AM</td></tr>
        </tbody>
      </table>
      <p id="noOrders" class="hidden px-5 py-8 text-center text-sm text-slate-500">No matching orders found.</p>
    </div>
  </section>
  <p class="pb-2 text-xs text-slate-400">© 2026 DivyaMart</p>
</main>
@endsection

@push('scripts')
<script>
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const mainContent = document.getElementById('mainContent');
  const menuButton = document.getElementById('menuButton');
  const sidebarToggleButton = document.getElementById('sidebarToggleButton');

  function openSidebar() {
    sidebar.style.transform = '';
    sidebar.classList.remove('-translate-x-full');
    backdrop.classList.remove('hidden');
    menuButton.setAttribute('aria-expanded', 'true');
  }
  function closeSidebar() {
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('hidden');
    menuButton.setAttribute('aria-expanded', 'false');
  }

  menuButton.addEventListener('click', openSidebar);
  document.getElementById('bottomMenuButton').addEventListener('click', openSidebar);
  document.getElementById('closeSidebarButton').addEventListener('click', closeSidebar);
  backdrop.addEventListener('click', closeSidebar);
  sidebarToggleButton.addEventListener('click', () => {
    const collapsed = sidebarToggleButton.getAttribute('aria-expanded') === 'true';
    sidebar.style.transform = collapsed ? 'translateX(-100%)' : '';
    mainContent.style.paddingLeft = collapsed ? '0' : '';
    sidebarToggleButton.setAttribute('aria-expanded', String(!collapsed));
    sidebarToggleButton.setAttribute('aria-label', collapsed ? 'Show sidebar' : 'Hide sidebar');
  });
  window.addEventListener('resize', () => {
    if (window.innerWidth < 1024) {
      sidebar.style.transform = '';
      mainContent.style.paddingLeft = '';
      sidebarToggleButton.setAttribute('aria-expanded', 'true');
    }
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeSidebar();
  });
  document.querySelectorAll('[data-nav]').forEach(link => link.addEventListener('click', () => {
    document.querySelectorAll('[data-nav]').forEach(item => {
      item.classList.remove('border-orange-400', 'bg-white/10', 'font-medium', 'text-white');
      item.classList.add('border-transparent', 'text-slate-300');
    });
    link.classList.remove('border-transparent', 'text-slate-300');
    link.classList.add('border-orange-400', 'bg-white/10', 'font-medium', 'text-white');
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

  const searchInputs = [document.getElementById('globalSearch'), document.getElementById('mobileOrderSearch')];
  const orderRows = [...document.querySelectorAll('#ordersTable tr')];
  const noOrders = document.getElementById('noOrders');
  function filterOrders(source) {
    searchInputs.forEach(input => {
      if (input !== source) input.value = source.value;
    });
    const query = source.value.trim().toLowerCase();
    let visible = 0;
    orderRows.forEach(row => {
      const match = row.innerText.toLowerCase().includes(query);
      row.classList.toggle('hidden', !match);
      if (match) visible++;
    });
    noOrders.classList.toggle('hidden', visible !== 0);
  }
  searchInputs.forEach(input => input.addEventListener('input', () => filterOrders(input)));

  document.getElementById('notificationButton').addEventListener('click', () => {
    document.getElementById('notificationCount').classList.add('hidden');
    document.getElementById('notificationButton').setAttribute('aria-label', 'Notifications');
    alert('You are all caught up!');
  });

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
  const salesChart = new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: { labels: chartLabels[30], datasets: [{ data: chartValues[30], borderColor: '#f97316', backgroundColor: 'transparent', fill: false, tension: 0.2, borderWidth: 2, pointRadius: 2, pointHoverRadius: 4, pointBackgroundColor: '#fff', pointBorderColor: '#f97316', pointBorderWidth: 2 }] },
    options: {
      maintainAspectRatio: false,
      responsive: true,
      plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => ' Sales: ₹' + context.parsed.y.toLocaleString('en-IN') + 'K' } } },
      scales: {
        x: { grid: { display: false }, ticks: { color: '#64748b', maxRotation: 0, autoSkip: true } },
        y: { beginAtZero: true, grid: { color: '#e8edf3' }, ticks: { color: '#64748b', callback: value => value === 0 ? '0' : value + 'K' } }
      }
    }
  });
  document.querySelectorAll('.period-btn').forEach(button => button.addEventListener('click', () => {
    const period = button.dataset.period;
    document.querySelectorAll('.period-btn').forEach(item => {
      item.className = 'period-btn border-b-2 border-transparent px-2.5 py-1.5 text-slate-500 hover:text-slate-900';
      item.setAttribute('aria-pressed', 'false');
    });
    button.className = 'period-btn border-b-2 border-orange-500 px-2.5 py-1.5 text-orange-700';
    button.setAttribute('aria-pressed', 'true');
    salesChart.data.labels = chartLabels[period];
    salesChart.data.datasets[0].data = chartValues[period];
    salesChart.update();
  }));

  document.getElementById('dateRange').addEventListener('change', event => {
    const value = event.target.value;
    const period = value === 'Last 7 Days' ? '7' : value === 'Last 90 Days' || value === 'This Year' ? '90' : '30';
    document.querySelector(`[data-period="${period}"]`).click();
  });
</script>
@endpush
