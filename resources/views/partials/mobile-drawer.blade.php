<!-- Mobile Navigation Drawer -->
<div class="mobile-nav-backdrop" id="mobileNavBackdrop"></div>
<aside class="mobile-nav-drawer" id="mobileNavDrawer" aria-label="Mobile Navigation" aria-hidden="true" inert>
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <span class="eyebrow">Navigation</span>
      <button type="button" class="drawer-close" id="mobileNavClose" aria-label="Close menu">&times;</button>
    </div>
    <nav class="mobile-nav-links">
      <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
      <a href="{{ route('collections') }}" class="mobile-nav-link {{ request()->routeIs('collections') ? 'is-active' : '' }}">Collections</a>
      <a href="{{ route('explorer') }}" class="mobile-nav-link {{ request()->routeIs('explorer') ? 'is-active' : '' }}">Material Explorer</a>
      <a href="{{ route('calculator') }}" class="mobile-nav-link {{ request()->routeIs('calculator') ? 'is-active' : '' }}">Tile Calculator</a>
      <a href="{{ route('instagram') }}" class="mobile-nav-link {{ request()->routeIs('instagram') ? 'is-active' : '' }}">Instagram</a>
      <a href="{{ route('showrooms') }}" class="mobile-nav-link {{ request()->routeIs('showrooms') ? 'is-active' : '' }}">Showrooms</a>
    </nav>
  </div>
  <div style="display:grid;gap:0.75rem;">
    <a href="{{ route('showrooms') }}#consultation" class="btn btn-primary mobile-nav-link">Book Showroom Visit</a>
    <a href="tel:+917035641127" class="btn btn-outline">Call HTMS: +91 70356 41127</a>
  </div>
</aside>