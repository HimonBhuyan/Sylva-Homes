<!-- 6. ATELIER PHILOSOPHY & ARCHITECT SUPPORT -->
<section class="atelier-band">
  <div class="container atelier-grid">
    <div class="atelier-image-frame atelier-sticky" data-reveal>
      <div class="atelier-img-clip" data-curtain>
        <img data-parallax="0.05" src="{{ asset('assets/atelier-detail.jpg') }}" alt="Architectural material moodboard with marble, fluted terracotta, brushed brass tap valve, and teak sample" loading="lazy" decoding="async" />
      </div>
      <div class="atelier-caption">
        <span>CHIRING CHAPORI · TR PHUKAN RD</span>
        <span>4.9 &#9733; GOOGLE RATED (145)</span>
      </div>
    </div>

    <div data-reveal>
      <span class="eyebrow">Showroom Ecosystem</span>
      <h2>Designed for homeowners, masons &amp; architects.</h2>
      <p class="atelier-lead">
        Inside our Chiring Chapori showroom, black track lighting illuminates angled slab racks, arched backlit LED vanity mockups, faucet testing counters, and a dual-division studio uniting HTMS and PMH.
      </p>

      <div class="atelier-pillars" data-reveal-stagger>
        @foreach ($atelierPillars as $pillar)
          <div class="atelier-item" data-reveal-item>
            <div class="atelier-num">{{ $pillar['num'] }}</div>
            <div>
              <h3>{{ $pillar['title'] }}</h3>
              <p>{{ $pillar['description'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
