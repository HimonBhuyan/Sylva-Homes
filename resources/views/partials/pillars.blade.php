<!-- 4. THE FOUR ARCHITECTURAL PILLARS (FULL-BLEED GALLERY BENTO) -->
<section id="collections" class="section-block">
  <div class="container">
    <div class="section-head" data-reveal>
      <div>
        <span class="eyebrow">HTMS + PMH Material Pillars</span>
        <h2>Curated for modern Assamese homes &amp; spaces.</h2>
      </div>
      <p class="section-head-note">
        From Chiring Chapori’s arched glass showroom of Italian slabs and LED vanities to South Amolapatty’s ply, veneers, and modular kitchens.
      </p>
    </div>

    <div class="pillars-bento pillars-bento--gallery" data-reveal-stagger>
      @foreach ($pillars as $pillar)
        <article class="pillar-card pillar-card--gallery pillar-card--{{ $pillar['layout'] }}" data-reveal-item>
          <div class="pillar-gallery-bg" data-curtain>
            <img data-parallax="0.04" src="{{ asset($pillar['image']) }}" alt="{{ $pillar['alt'] }}" loading="lazy" decoding="async" />
            <div class="pillar-gallery-scrim" aria-hidden="true"></div>
          </div>
          <span class="pillar-index">{{ $pillar['index'] }}</span>

          <div class="pillar-gallery-content">
            <span class="pillar-tags">{{ $pillar['tags'] }}</span>
            <h3>{{ $pillar['title'] }}</h3>
            <p>{{ $pillar['description'] }}</p>
            <button type="button" class="pillar-gallery-btn" data-filter-jump="{{ $pillar['filter'] }}">
              Filter in Explorer &rarr;
            </button>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
