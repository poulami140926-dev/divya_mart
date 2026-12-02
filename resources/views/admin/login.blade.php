<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | DivyaMart Admin Portal</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
  <div class="flex min-h-screen flex-col lg:flex-row">
    <!-- Left Brand Panel (Desktop) -->
    <aside class="relative hidden w-full flex-col justify-between overflow-hidden bg-[#17243d] p-10 text-white lg:flex lg:w-[46%] xl:w-[42%]">
      <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-orange-500/15 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-orange-400/10 blur-3xl"></div>

      <!-- Brand Logo -->
      <div class="relative z-10 flex items-center gap-3.5">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-2xl font-bold shadow-lg shadow-orange-500/25">D</div>
        <div>
          <div class="text-2xl font-extrabold tracking-tight">Divya<span class="text-orange-400">Mart</span></div>
          <div class="text-[11px] tracking-wide text-slate-300">Shop Smart Live Better</div>
        </div>
      </div>

      <!-- Portal Intro -->
      <div class="relative z-10 my-auto max-w-md py-12">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-orange-300">
          <span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span>
          Admin Control Center
        </span>
        <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight xl:text-4xl">
          Manage your store with clarity and speed.
        </h1>
        <p class="mt-3 text-sm leading-relaxed text-slate-300">
          Monitor live orders, track inventory across electronics, EV, and puja collections, and keep store operations running smoothly.
        </p>

        <div class="mt-8 space-y-3.5">
          <div class="flex items-center gap-3.5 rounded-xl border border-white/10 bg-white/5 px-4 py-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-500/20 text-orange-400">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.8h8.9a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-white">Orders &amp; Fulfilment</p>
              <p class="text-xs text-slate-300">Track pending, processing, and delivered orders in real time.</p>
            </div>
          </div>

          <div class="flex items-center gap-3.5 rounded-xl border border-white/10 bg-white/5 px-4 py-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-500/20 text-orange-400">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V10m5 10V4m5 16v-7m5 7V7m-17 15h20"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-white">Sales &amp; Revenue Insights</p>
              <p class="text-xs text-slate-300">Analyze 7D, 30D, and 90D store performance at a glance.</p>
            </div>
          </div>

          <div class="flex items-center gap-3.5 rounded-xl border border-white/10 bg-white/5 px-4 py-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-500/20 text-orange-400">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-white">Protected Admin Access</p>
              <p class="text-xs text-slate-300">Authorized personnel only with full session control.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="relative z-10 flex items-center justify-between border-t border-white/10 pt-5 text-xs text-slate-400">
        <span>© 2026 DivyaMart Admin</span>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium text-slate-200 transition hover:text-orange-400">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 18-6-6 6-6"/></svg>
          Back to Storefront
        </a>
      </div>
    </aside>

    <!-- Right Login Form Area -->
    <main class="flex flex-1 flex-col justify-between px-4 py-8 sm:px-6 lg:px-12">
      <!-- Mobile Brand Header -->
      <div class="flex items-center justify-between lg:hidden">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-lg font-bold text-white">D</div>
          <div>
            <div class="text-lg font-extrabold tracking-tight text-[#17243d]">Divya<span class="text-orange-500">Mart</span></div>
            <div class="text-[10px] text-slate-500">Admin Portal</div>
          </div>
        </a>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
          Storefront
        </a>
      </div>

      <!-- Centered Login Card -->
      <div class="mx-auto my-auto w-full max-w-md py-8">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm shadow-slate-200/50 sm:p-8">
          <div class="mb-6">
            <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#17243d] text-white">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h2 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Admin Sign In</h2>
            <p class="mt-1 text-sm text-slate-500">Sign in to access the DivyaMart management dashboard.</p>
          </div>

          @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
              {{ $errors->first() }}
            </div>
          @endif

          <form action="{{ route('admin.login.store') }}" method="POST" class="space-y-4">
            @csrf
            <!-- Email -->
            <div>
              <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Admin Email</label>
              <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                </span>
                <input
                  id="email"
                  name="email"
                  type="email"
                  required
                  autocomplete="email"
                  placeholder="admin@divyamart.com"
                  value="{{ old('email') }}"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:ring-2 focus:ring-orange-500/20"
                />
              </div>
            </div>

            <!-- Password -->
            <div>
              <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <a href="#forgot-password" class="text-xs font-semibold text-orange-600 hover:text-orange-700">Forgot password?</a>
              </div>
              <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input
                  id="password"
                  name="password"
                  type="password"
                  required
                  autocomplete="current-password"
                  placeholder="Enter your password"
                  class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-11 pr-11 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:ring-2 focus:ring-orange-500/20"
                />
                <button
                  type="button"
                  id="togglePassword"
                  aria-label="Toggle password visibility"
                  class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600"
                >
                  <svg id="eyeOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                  <svg id="eyeClosed" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-6.5 0-10-7-10-7a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="m1 1 22 22"/></svg>
                </button>
              </div>
            </div>

            <!-- Remember me -->
            <div class="flex items-center justify-between pt-0.5">
              <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input
                  type="checkbox"
                  name="remember"
                  class="h-4 w-4 rounded border-slate-300 text-orange-500 accent-orange-500 focus:ring-orange-400"
                />
                <span>Keep me signed in</span>
              </label>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Secure
              </span>
            </div>

            <!-- Submit -->
            <button
              type="submit"
              class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-orange-500 px-4 py-3 text-sm font-semibold text-white shadow-sm shadow-orange-500/20 transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2"
            >
              Sign In to Dashboard
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </button>
          </form>

          <div class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">
            Are you a store vendor?
            <a href="{{ route('vendor.dashboard') }}" class="font-semibold text-orange-600 hover:text-orange-700">Go to Vendor Portal</a>
          </div>
        </div>
      </div>

      <p class="text-center text-xs text-slate-400">© 2026 DivyaMart Admin. All rights reserved.</p>
    </main>
  </div>

  <script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    togglePassword.addEventListener('click', () => {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
      eyeOpen.classList.toggle('hidden', isPassword);
      eyeClosed.classList.toggle('hidden', !isPassword);
    });
  </script>
</body>
</html>
