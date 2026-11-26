<!-- TOP EXHIBITION & RATING RIBBON -->
<div class="top-ticker" role="region" aria-label="Showroom highlights">
  <div class="container top-ticker-inner">
    <span class="ticker-pill">
      <span class="ticker-dot" aria-hidden="true"></span>
      <span>4.9 &#9733; Google Rated (145 Reviews) · Chiring Chapori, Dibrugarh</span>
    </span>
    <span class="ticker-divider" aria-hidden="true">|</span>
    <span class="ticker-expo">
      <strong>BAIC Expo Guwahati:</strong> 26–29 Nov 2026 · AEI Chandmari · Booth DP 10, Hall 2
    </span>
  </div>
</div>

<!-- 1. STICKY MINIMALIST HEADER -->
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a href="{{ route('home') }}" class="brand-mark">
      <span class="brand-emblem" aria-hidden="true">
        <!-- Geometric Hexagonal Interlocking S Emblem matching @sylvahomehtms.dibrugarh -->
        <svg width="24" height="24" viewBox="0 0 32 32" fill="none">
          <polygon points="16,2 28,9 28,23 16,30 4,23 4,9" stroke="#C6984E" stroke-width="1.4" fill="#111513" />
          <path
            d="M16 7.5L23.2 11.7V14.4L16 10.3L11.2 13.1L23.2 20.1V20.3L16 24.5L8.8 20.3V17.6L16 21.7L20.8 18.9L8.8 11.9V11.7L16 7.5Z"
            fill="#F4F0E8" />
        </svg>
      </span>
      <span class="brand-wordmark">
        <span class="brand-name">SYLVA HOME <span class="brand-assamese" lang="as">চিলভা হোম</span></span>
        <span class="brand-sub">HOUSE OF TILES, MARBLES &amp; SANITARY</span>
      </span>
    </a>

    <nav class="main-nav" aria-label="Primary Navigation">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
      <a href="{{ route('collections') }}" class="{{ request()->routeIs('collections') ? 'is-active' : '' }}">Collections</a>
      <a href="{{ route('explorer') }}" class="{{ request()->routeIs('explorer') ? 'is-active' : '' }}">Material Explorer</a>
      <a href="{{ route('calculator') }}" class="{{ request()->routeIs('calculator') ? 'is-active' : '' }}">Tile Calculator</a>
      <a href="{{ route('instagram') }}" class="{{ request()->routeIs('instagram') ? 'is-active' : '' }}">Instagram</a>
      <a href="{{ route('showrooms') }}" class="{{ request()->routeIs('showrooms') ? 'is-active' : '' }}">Showrooms</a>
    </nav>

    <div class="header-actions">
      <button type="button" class="shortlist-trigger" id="headerShortlistBtn" aria-controls="shortlistDrawer"
        aria-expanded="false">
        <span>Shortlist</span>
        <span class="shortlist-count" id="headerShortlistCount">0</span>
      </button>
      <a href="{{ route('showrooms') }}#consultation" class="btn btn-primary header-cta">Book Visit</a>
      <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Open menu" aria-expanded="false">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <line x1="3" y1="6" x2="21" y2="6" />
          <line x1="3" y1="12" x2="21" y2="12" />
          <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
      </button>
    </div>
  </div>
</header>