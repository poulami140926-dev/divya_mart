@extends('admin.layouts.app')

@section('title', 'Seller Application Details | DivyaMart Admin')

@section('content')
@php
  $statusStyles = match ($application->status) {
      'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/15',
      'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/15',
      'under_review' => 'bg-blue-50 text-blue-700 ring-blue-600/15',
      default => 'bg-orange-50 text-orange-700 ring-orange-600/15',
  };
  $display = static fn ($value) => filled($value) ? $value : '—';
@endphp

<main class="mx-auto max-w-[1200px] space-y-6 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-8">
  <a href="{{ route('admin.seller-applications') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 transition hover:text-orange-700">
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    Back to seller requests
  </a>

  <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
      <div class="flex items-start gap-4">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-600">
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01M16 13v.01M16 16v.01M16 19v.01"/></svg>
        </span>
        <div>
          <p class="text-xs font-semibold uppercase tracking-wide text-orange-600">Seller application</p>
          <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ $application->shop_name }}</h1>
          <p class="mt-1 text-sm text-slate-500">{{ $application->application_number }} <span class="px-1">·</span> Submitted {{ ($application->submitted_at ?? $application->created_at)?->format('M j, Y \a\t g:i A') ?? '—' }}</p>
        </div>
      </div>
      <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusStyles }}">
        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
        {{ str_replace('_', ' ', $application->status) }}
      </span>
    </div>
  </section>

  <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
      <div class="border-b border-slate-100 px-5 py-4">
        <h2 class="font-bold text-slate-900">Applicant information</h2>
        <p class="mt-1 text-xs text-slate-500">Contact details provided by the seller</p>
      </div>
      <dl class="grid grid-cols-1 gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
        <div><dt class="text-xs font-medium text-slate-500">Full name</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->full_name }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Email</dt><dd class="mt-1 break-all text-sm font-semibold text-slate-800"><a class="hover:text-orange-700" href="mailto:{{ $application->email }}">{{ $application->email }}</a></dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Phone</dt><dd class="mt-1 text-sm font-semibold text-slate-800"><a class="hover:text-orange-700" href="tel:{{ $application->phone }}">{{ $application->phone }}</a></dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Alternate phone</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $display($application->alternate_phone) }}</dd></div>
      </dl>
    </section>

    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
      <div class="border-b border-slate-100 px-5 py-4">
        <h2 class="font-bold text-slate-900">Shop details</h2>
        <p class="mt-1 text-xs text-slate-500">Business profile and category</p>
      </div>
      <dl class="grid grid-cols-1 gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
        <div><dt class="text-xs font-medium text-slate-500">Shop name</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->shop_name }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Shop URL slug</dt><dd class="mt-1 break-all text-sm font-semibold text-slate-800">{{ $application->shop_slug }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Business type</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->business_type }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Primary category</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->primary_category }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-xs font-medium text-slate-500">Shop description</dt><dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $display($application->shop_description) }}</dd></div>
      </dl>
    </section>

    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
      <div class="border-b border-slate-100 px-5 py-4">
        <h2 class="font-bold text-slate-900">Business address &amp; KYC</h2>
        <p class="mt-1 text-xs text-slate-500">Registered business location and tax details</p>
      </div>
      <dl class="grid grid-cols-1 gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
        <div class="sm:col-span-2"><dt class="text-xs font-medium text-slate-500">Address</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->address_line_1 }}{{ $application->address_line_2 ? ', '.$application->address_line_2 : '' }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">City</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->city }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">State</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->state }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">PIN code</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->pincode }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">GSTIN</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $display($application->gstin) }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">PAN</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->pan_number }}</dd></div>
      </dl>
    </section>

    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
      <div class="border-b border-slate-100 px-5 py-4">
        <h2 class="font-bold text-slate-900">Bank &amp; payout details</h2>
        <p class="mt-1 text-xs text-slate-500">Payout information provided for seller settlement</p>
      </div>
      <dl class="grid grid-cols-1 gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
        <div><dt class="text-xs font-medium text-slate-500">Account holder</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->bank_account_name }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Bank name</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->bank_name }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">Account number</dt><dd class="mt-1 text-sm font-semibold text-slate-800">{{ $application->bank_account_number }}</dd></div>
        <div><dt class="text-xs font-medium text-slate-500">IFSC code</dt><dd class="mt-1 text-sm font-semibold uppercase text-slate-800">{{ $application->ifsc_code }}</dd></div>
      </dl>
    </section>
  </div>
</main>
@endsection
