<!-- 3. AUTHORIZED PARTNER BRANDS MARQUEE & 3D FLIP GRID -->
<section id="brands" class="brands-strip" aria-label="Authorized Partner Brands">
  <div class="container">
    <div class="brands-header" data-reveal>
      <span class="eyebrow">Featured Brands &amp; Trade Partners</span>
      <p>Hover or tap any partner card to flip for Dibrugarh showroom highlights.</p>
    </div>
  </div>

  <div class="brands-marquee" aria-hidden="true">
    <div class="brands-marquee-track">
      @foreach (array_merge($brands, $brands) as $brand)
        <span class="marquee-pill">
          <strong>{{ $brand['name'] }}</strong>
          <span>{{ $brand['desc'] }}</span>
        </span>
      @endforeach
    </div>
  </div>

  <div class="container">
    <div class="brands-grid brands-grid--eight" data-reveal-stagger>
      @foreach ($brands as $brand)
        <div class="brand-flip-card" data-reveal-item>
          <button
            type="button"
            class="brand-flip-inner"
            aria-expanded="false"
            aria-label="{{ $brand['name'] }} — flip card for showroom details"
          >
            <div class="brand-face brand-face--front">
              <div class="brand-face-top">
                <span class="brand-division-tag">{{ $brand['division'] }}</span>
                <span class="flip-hint-icon" aria-hidden="true">&#8635;</span>
              </div>
              <div>
                <div class="brand-cell-name">{{ $brand['name'] }}</div>
                <div class="brand-cell-desc">{{ $brand['desc'] }}</div>
              </div>
            </div>

            <div class="brand-face brand-face--back">
              <div class="brand-back-kicker">{{ $brand['division'] }}</div>
              <p class="brand-back-copy">{{ $brand['highlight'] }}</p>
              <span class="brand-back-cta" data-brand-jump="{{ $brand['filter'] }}">Explore Line &rarr;</span>
            </div>
          </button>
        </div>
      @endforeach
    </div>
  </div>
</section>
