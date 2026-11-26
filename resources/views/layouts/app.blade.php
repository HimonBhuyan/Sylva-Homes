<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Sylva Home HTMS — House of Tiles, Marbles & Sanitary | Dibrugarh')</title>
  <meta name="description" content="@yield('meta_description', "Sylva Home HTMS — Dibrugarh's destination for 10.5×5.5 ft Italian slabs, Spanish tiles, 40+ granites, 20mm quartz, LED vanity suites, and uPVC solutions at Chiring Chapori & South Amolapatty.")" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='4' fill='%23111513'/%3E%3Cpath d='M16 4L26.5 10V14.5L16 8.5L9.5 12.2L26.5 22V22L16 28L5.5 22V17.5L16 23.5L22.5 19.8L5.5 10L16 4Z' fill='%23C6984E'/%3E%3C/svg%3E" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="{{ asset('css/sylva.css') }}" />
  @stack('styles')
</head>
<body class="{{ request()->routeIs('home') ? 'is-preloading' : '' }}">
  @if (request()->routeIs('home'))
    @include('partials.preloader')
  @endif

  <div class="scroll-progress-track" aria-hidden="true">
    <div class="scroll-progress-bar" id="scrollProgressBar"></div>
  </div>

  @include('partials.header')
  @include('partials.mobile-drawer')

  <main id="top">
    @yield('content')
  </main>

  @include('partials.footer')
  @include('partials.shortlist-drawer')

  <!-- Floating Scroll-to-Top Kinetic Ring -->
  <button type="button" class="scroll-top-ring" id="scrollTopBtn" aria-label="Scroll back to top">
    <svg width="46" height="46" viewBox="0 0 46 46" aria-hidden="true">
      <circle class="ring-track" cx="23" cy="23" r="20" />
      <circle class="ring-progress" id="scrollRingCircle" cx="23" cy="23" r="20" />
    </svg>
    <span class="ring-arrow" aria-hidden="true">&uarr;</span>
  </button>

  <script>
    window.SYLVA_CONFIG = {
      catalog: @json($catalogForJs ?? []),
      explorerUrl: @json(route('explorer')),
      showroomsUrl: @json(route('showrooms')),
      consultationEndpoint: @json(route('consultation.submit')),
      csrfToken: @json(csrf_token()),
      initialFilter: @json($initialFilter ?? 'all'),
      isHome: @json(request()->routeIs('home'))
    };
  </script>
  @stack('scripts')
  <script src="{{ asset('js/sylva.js') }}"></script>
</body>
</html>
