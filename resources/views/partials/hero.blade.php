<!-- 2. CINEMATIC FULL-BLEED 4K ARCHITECTURAL HERO -->
<section class="hero hero--cinema">
  <div class="hero-cinema-media" aria-hidden="true">
    @foreach ($heroVignettes as $idx => $vig)
      <img
        src="{{ asset($vig['image']) }}"
        alt="{{ $vig['alt'] }}"
        class="hero-cinema-bg {{ $idx === 0 ? 'is-active' : '' }}"
        data-hero-slide="{{ $idx }}"
      />
    @endforeach
    <div class="hero-cinema-scrim"></div>
  </div>

  <div class="container hero-cinema-grid">
    <div class="hero-copy hero-copy--dark">
      <span class="eyebrow eyebrow--gold hero-anim">Sylva Home HTMS · Chiring Chapori, Dibrugarh</span>
      <h1 class="hero-title hero-title--cinema hero-anim hero-anim-d1">
        One Tile. <em>Endless</em> Architectural Possibilities.
      </h1>
      <p class="hero-subtitle hero-subtitle--cinema hero-anim hero-anim-d2">
        4K architectural surface gallery for <strong>10.5×5.5 ft Italian slabs</strong>, Spanish 200×200mm collections, 40+ natural granites, 20mm quartz, and arched LED vanities—paired with South Amolapatty PMH.
      </p>

      <div class="hero-actions hero-anim hero-anim-d3">
        <a href="{{ route('explorer') }}" class="btn btn-brass btn-sheen">Explore Material Catalog &rarr;</a>
        <a href="{{ route('calculator') }}" class="btn btn-glass">Tile Area Calculator</a>
      </div>

      <div class="hero-glass-metrics hero-anim hero-anim-d3">
        <div class="glass-metric">
          <strong><span data-count-to="4.9" data-decimals="1">4.9</span> &#9733; Rating</strong>
          <span>145+ Google reviews</span>
        </div>
        <div class="glass-metric">
          <strong><span data-count-to="40" data-suffix="+">40+</span> Granites</strong>
          <span>Courtyard swing-racks</span>
        </div>
        <div class="glass-metric">
          <strong>HTMS + PMH</strong>
          <span>Two Dibrugarh studios</span>
        </div>
      </div>
    </div>

    <div class="hero-cinema-controls hero-anim hero-anim-d2">
      <div class="hero-glass-card" id="heroVignetteCard" data-tilt>
        <div class="hero-spec-kicker">
          <span>Active 4K Scene</span>
          <span id="heroVignetteLocation">{{ $heroVignettes[0]['location'] }}</span>
        </div>
        <div class="hero-spec-title" id="heroVignetteTitle">{{ $heroVignettes[0]['title'] }}</div>
        <div class="hero-spec-meta" id="heroVignetteSpecs">
          @foreach ($heroVignettes[0]['specs'] as $specTag)
            <span>{{ $specTag }}</span>
          @endforeach
        </div>
      </div>

      <div class="hero-switcher" role="tablist" aria-label="Switch showroom showcase scene">
        @foreach ($heroVignettes as $idx => $vig)
          <button
            type="button"
            class="hero-switch-pill {{ $idx === 0 ? 'is-active' : '' }}"
            role="tab"
            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
            data-hero-switch="{{ $idx }}"
            data-title="{{ $vig['title'] }}"
            data-location="{{ $vig['location'] }}"
            data-specs="{{ implode('|', $vig['specs']) }}"
          >
            <span class="switch-code">{{ $vig['code'] }}</span>
            <span class="switch-label">{{ $vig['label'] }}</span>
          </button>
        @endforeach
      </div>
    </div>
  </div>
</section>
