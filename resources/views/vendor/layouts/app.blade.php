<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'DivyaMart Vendor Portal')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
  <div class="min-h-screen">
    <!-- Mobile backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 lg:hidden"></div>

    @include('vendor.partials.sidebar')

    <!-- Main area -->
    <div class="min-h-screen lg:pl-64">
      @include('vendor.partials.header')

      @yield('content')
    </div>

    @include('vendor.partials.mobile-nav')
  </div>

  @stack('scripts')
</body>
</html>
