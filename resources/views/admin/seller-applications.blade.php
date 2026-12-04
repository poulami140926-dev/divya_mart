@extends('admin.layouts.app')

@section('title', 'Seller Requests | DivyaMart Admin')

@section('content')
<main class="mx-auto max-w-[1600px] space-y-6 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-8">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <p class="text-sm font-semibold text-orange-600">SELLER MANAGEMENT</p>
      <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Seller requests</h1>
      <p class="mt-1 text-sm text-slate-500">Review and keep track of businesses applying to join DivyaMart.</p>
    </div>
    <a href="{{ route('seller.join') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-orange-200 hover:text-orange-700">
      View seller application form
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 3h7v7m-1-6-9 9"/><path d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/></svg>
    </a>
  </div>

  @if (session('status'))
    <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
  @endif

  <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Seller application summary">
    <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <p class="text-sm font-medium text-slate-500">Total applications</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V5a2 2 0 0 1 2-2h9l5 5v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1z"/><path d="M14 3v5h5M8 13h8m-8 4h8"/></svg>
        </span>
      </div>
      <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($totalCount) }}</p>
      <p class="mt-1 text-xs text-slate-500">Applications received</p>
    </article>
    <article class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <p class="text-sm font-medium text-slate-500">Awaiting review</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </span>
      </div>
      <p class="mt-3 text-3xl font-bold tracking-tight text-orange-600">{{ number_format($pendingCount) }}</p>
      <p class="mt-1 text-xs text-slate-500">Pending applications</p>
    </article>
    <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
      <div class="flex items-center justify-between">
        <p class="text-sm font-medium text-slate-500">Approved sellers</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 7 10 17l-5-5"/><circle cx="12" cy="12" r="10"/></svg>
        </span>
      </div>
      <p class="mt-3 text-3xl font-bold tracking-tight text-emerald-600">{{ number_format($approvedCount) }}</p>
      <p class="mt-1 text-xs text-slate-500">Ready to sell</p>
    </article>
  </section>

  <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-4 sm:p-5">
      <form method="GET" action="{{ route('admin.seller-applications') }}" class="flex flex-col gap-3 md:flex-row">
        <label class="relative min-w-0 flex-1">
          <span class="sr-only">Search seller requests</span>
          <svg class="absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
          <input type="search" name="search" value="{{ $search }}" placeholder="Search name, shop, email or application ID" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:ring-2 focus:ring-orange-500/15" />
        </label>
        <label class="sr-only" for="applicationStatus">Filter by application status</label>
        <select id="applicationStatus" name="status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-700 outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-500/15">
          <option value="">All statuses</option>
          <option value="pending" @selected($status === 'pending')>Pending</option>
          <option value="under_review" @selected($status === 'under_review')>Under review</option>
          <option value="approved" @selected($status === 'approved')>Approved</option>
          <option value="rejected" @selected($status === 'rejected')>Rejected</option>
        </select>
        <button type="submit" class="rounded-xl bg-[#17243d] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">Search</button>
        @if ($search || $status)
          <a href="{{ route('admin.seller-applications') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Clear</a>
        @endif
      </form>
      <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-sm font-bold text-slate-900">Applications <span class="ml-1 font-medium text-slate-400">({{ $applications->total() }})</span></h2>
        <p class="text-xs text-slate-500">Newest submissions first</p>
      </div>
    </div>

    @if ($applications->isNotEmpty())
      <div class="overflow-x-auto">
        <table class="w-full min-w-[1020px] text-left text-sm">
          <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
            <tr>
              <th scope="col" class="px-5 py-3.5">Seller / Application</th>
              <th scope="col" class="px-5 py-3.5">Shop</th>
              <th scope="col" class="px-5 py-3.5">Contact</th>
              <th scope="col" class="px-5 py-3.5">Location</th>
              <th scope="col" class="px-5 py-3.5">Submitted</th>
              <th scope="col" class="px-5 py-3.5">Status</th>
              <th scope="col" class="px-5 py-3.5"><span class="sr-only">Actions</span></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ($applications as $application)
              @php
                $statusStyles = match ($application->status) {
                    'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/15',
                    'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/15',
                    'under_review' => 'bg-blue-50 text-blue-700 ring-blue-600/15',
                    default => 'bg-orange-50 text-orange-700 ring-orange-600/15',
                };
              @endphp
              <tr class="transition hover:bg-slate-50/80">
                <td class="px-5 py-4">
                  <p class="font-semibold text-slate-900">{{ $application->full_name }}</p>
                  <p class="mt-1 text-xs font-medium text-slate-500">{{ $application->application_number }}</p>
                </td>
                <td class="px-5 py-4">
                  <p class="font-medium text-slate-800">{{ $application->shop_name }}</p>
                  <p class="mt-1 text-xs text-slate-500">{{ $application->primary_category }} · {{ $application->business_type }}</p>
                </td>
                <td class="px-5 py-4">
                  <a href="mailto:{{ $application->email }}" class="block text-slate-700 transition hover:text-orange-700">{{ $application->email }}</a>
                  <a href="tel:{{ $application->phone }}" class="mt-1 block text-xs text-slate-500 transition hover:text-orange-700">{{ $application->phone }}</a>
                </td>
                <td class="px-5 py-4 text-slate-600">{{ $application->city }}, {{ $application->state }}</td>
                <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                  {{ ($application->submitted_at ?? $application->created_at)?->format('M j, Y') ?? '—' }}
                </td>
                <td class="px-5 py-4">
                  <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusStyles }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ str_replace('_', ' ', $application->status) }}
                  </span>
                </td>
                <td class="px-5 py-4 text-right">
                  <div class="flex flex-wrap items-center justify-end gap-2">
                    <a href="{{ route('admin.seller-applications.show', $application) }}" aria-label="View application for {{ $application->full_name }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                      View
                    </a>
                    @if (in_array($application->status, ['pending', 'under_review'], true))
                      @if ($commissionRates->has($application->primary_category))
                        <button
                          type="button"
                          data-approve-seller
                          data-approve-url="{{ route('admin.seller-applications.approve', $application) }}"
                          data-shop-name="{{ $application->shop_name }}"
                          data-category="{{ $application->primary_category }}"
                          data-default-commission="{{ number_format($commissionRates->get($application->primary_category), 2, '.', '') }}"
                          class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                        >Approve</button>
                      @else
                        <span class="text-xs text-amber-700" title="The category must exist before this seller can be approved">Category rate unavailable</span>
                      @endif
                      <form method="POST" action="{{ route('admin.seller-applications.reject', $application) }}" onsubmit="return confirm('Reject this seller application?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-white px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2">Reject</button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if ($applications->hasPages())
        <div class="border-t border-slate-100 px-4 py-4 sm:px-5">
          {{ $applications->links() }}
        </div>
      @endif
    @else
      <div class="px-6 py-16 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 20V5a2 2 0 0 1 2-2h9l5 5v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1z"/><path d="M14 3v5h5M8 13h8m-8 4h5"/></svg>
        </span>
        <h3 class="mt-4 text-base font-semibold text-slate-900">{{ $search || $status ? 'No matching applications' : 'No seller requests yet' }}</h3>
        <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
          {{ $search || $status ? 'Try another search or clear the selected filters.' : 'New seller applications will appear here after they complete the onboarding form.' }}
        </p>
        @if ($search || $status)
          <a href="{{ route('admin.seller-applications') }}" class="mt-4 inline-flex rounded-lg px-3 py-2 text-sm font-semibold text-orange-700 hover:bg-orange-50">Clear filters</a>
        @endif
      </div>
    @endif
  </section>

  <dialog id="approveSellerDialog" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/50">
    <form id="approveSellerForm" method="POST" class="space-y-5 p-5 sm:p-6">
      @csrf
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Approve seller</p>
        <h2 class="mt-1 text-xl font-bold">Confirm commission rate</h2>
        <p class="mt-2 text-sm text-slate-600">The selected category's current commission is prefilled. Adjust it for this seller if needed.</p>
      </div>
      <div class="rounded-xl bg-slate-50 p-4">
        <p id="approvalShopName" class="font-semibold text-slate-900"></p>
        <p class="mt-1 text-sm text-slate-600">Primary category: <span id="approvalCategory" class="font-medium text-slate-800"></span></p>
      </div>
      <div>
        <label for="approvalCommission" class="mb-1.5 block text-sm font-medium text-slate-700">Commission (%)</label>
        <input id="approvalCommission" name="commission_percentage" type="number" min="0" max="100" step="0.01" required class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15" />
      </div>
      <div class="flex justify-end gap-2">
        <button id="cancelSellerApproval" type="button" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</button>
        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">Approve seller</button>
      </div>
    </form>
  </dialog>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const dialog = document.getElementById('approveSellerDialog');
  const form = document.getElementById('approveSellerForm');
  const commissionInput = document.getElementById('approvalCommission');

  document.querySelectorAll('[data-approve-seller]').forEach(function (button) {
    button.addEventListener('click', function () {
      form.action = button.dataset.approveUrl;
      document.getElementById('approvalShopName').textContent = button.dataset.shopName;
      document.getElementById('approvalCategory').textContent = button.dataset.category;
      commissionInput.value = button.dataset.defaultCommission;
      dialog.showModal();
      commissionInput.focus();
    });
  });

  document.getElementById('cancelSellerApproval').addEventListener('click', function () {
    dialog.close();
  });
});
</script>
@endpush
