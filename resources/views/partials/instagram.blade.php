<!-- 7. FROM OUR INSTAGRAM (@sylvahomehtms.dibrugarh) -->
<section id="instagram" class="section-block">
  <div class="container">
    <div class="ig-header-card" data-reveal>
      <div>
        <span class="eyebrow">Live Social Showcase · 150 Posts · 414 Followers</span>
        <h2 style="margin-top:0.75rem;font-size:clamp(2.1rem,3.8vw,3.2rem);">From Our Instagram</h2>
        <a href="https://www.instagram.com/sylvahomehtms.dibrugarh/" target="_blank" rel="noopener noreferrer" class="ig-handle-pill">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="2" y="2" width="20" height="20" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
          </svg>
          <span>@sylvahomehtms.dibrugarh</span>
        </a>
      </div>
      <a href="https://www.instagram.com/sylvahomehtms.dibrugarh/" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
        Follow @sylvahomehtms.dibrugarh &nearr;
      </a>
    </div>

    <div class="ig-grid" data-reveal-stagger>
      @foreach ($instagramPosts as $post)
        <a href="https://www.instagram.com/sylvahomehtms.dibrugarh/" target="_blank" rel="noopener noreferrer" class="ig-tile" data-reveal-item data-tilt>
          <span class="ig-badge">{{ $post['badge'] }}</span>
          <img src="{{ asset($post['image']) }}" alt="{{ $post['alt'] }}" loading="lazy" decoding="async" />
          <div class="ig-overlay">
            <strong>{{ $post['title'] }}</strong>
            <span>{{ $post['subtitle'] }}</span>
          </div>
        </a>
      @endforeach
    </div>

    <p class="ig-demo-note" data-reveal>Curated from @sylvahomehtms.dibrugarh reels &amp; showroom highlights · Visit us at BAIC Expo Guwahati (26–29 Nov 2026, Booth DP 10, Hall 2)</p>
  </div>
</section>
