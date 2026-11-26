<!-- 5. INTERACTIVE MATERIAL EXPLORER & 3D FLIP SPEC CARDS -->
<section id="explorer" class="section-block explorer-section">
  <div class="container">
    <div class="section-head" data-reveal>
      <div>
        <span class="eyebrow">Interactive Material Explorer</span>
        <h2>Flip cards to inspect specs &amp; build your shortlist.</h2>
      </div>
      <p class="section-head-note">
        Tap <strong>Specs &#8635;</strong> on any material card to flip it in 3D for bay availability, finish ratings, and pairing guidance—then shortlist items for Chiring Chapori or South Amolapatty.
      </p>
    </div>

    <div class="explorer-controls" data-reveal>
      <div class="filter-tabs" role="tablist" aria-label="Filter materials by category">
        <button type="button" class="filter-tab active" data-filter="all" role="tab" aria-selected="true">All Collections</button>
        <button type="button" class="filter-tab" data-filter="tiles" role="tab" aria-selected="false">Tiles &amp; Slabs</button>
        <button type="button" class="filter-tab" data-filter="marble" role="tab" aria-selected="false">Marble &amp; Granite</button>
        <button type="button" class="filter-tab" data-filter="sanitary" role="tab" aria-selected="false">Bath &amp; Sanitary</button>
        <button type="button" class="filter-tab" data-filter="upvc" role="tab" aria-selected="false">uPVC &amp; PMH Doors</button>
      </div>
      <div class="explorer-status" id="explorerCount">Showing {{ count($materials) }} of {{ count($materials) }} curated pieces</div>
    </div>

    <div class="materials-grid" id="materialsGrid" data-reveal-stagger>
      @foreach ($materials as $item)
        <article class="material-card" data-category="{{ $item['category'] }}" data-id="{{ $item['id'] }}" data-reveal-item>
          <div class="material-flip-scene">
            <div class="material-flip-inner">
              <!-- FRONT FACE -->
              <div class="material-face material-face--front">
                <div class="material-img-wrap" data-curtain>
                  <span class="material-brand-badge">{{ $item['brand'] }}</span>
                  <button type="button" class="material-flip-pill" data-flip-toggle aria-label="Flip {{ $item['title'] }} for technical specs">
                    Specs &#8635;
                  </button>
                  <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" loading="lazy" decoding="async" />
                </div>
                <div class="material-body">
                  <div>
                    <div class="material-cat">{{ $item['categoryLabel'] }}</div>
                    <h3 class="material-title">{{ $item['title'] }}</h3>
                    <span class="material-spec">{{ $item['spec'] }}</span>
                    <p class="material-desc">{{ $item['description'] }}</p>
                  </div>
                  <div class="material-action-row">
                    <span class="material-use">{{ $item['use'] }}</span>
                    <button type="button" class="shortlist-add-btn" data-add-id="{{ $item['id'] }}">+ Shortlist</button>
                  </div>
                </div>
              </div>

              <!-- BACK FACE (3D FLIP SPEC SHEET) -->
              <div class="material-face material-face--back" aria-hidden="true">
                <div class="material-back-head">
                  <span class="material-back-cat">{{ $item['brand'] }}</span>
                  <button type="button" class="material-flip-pill material-flip-pill--dark" data-flip-toggle aria-label="Flip {{ $item['title'] }} back to preview">
                    &larr; Photo
                  </button>
                </div>
                <h3 class="material-back-title">{{ $item['title'] }}</h3>

                <dl class="material-spec-list">
                  <div>
                    <dt>Showroom Bay</dt>
                    <dd>{{ $item['bay'] }}</dd>
                  </div>
                  <div>
                    <dt>Finish &amp; Grade</dt>
                    <dd>{{ $item['finish'] }}</dd>
                  </div>
                  <div>
                    <dt>Recommended Use</dt>
                    <dd>{{ $item['use'] }}</dd>
                  </div>
                  <div>
                    <dt>Studio Pairing</dt>
                    <dd>{{ $item['pairing'] }}</dd>
                  </div>
                </dl>

                <div class="material-back-foot">
                  <button type="button" class="shortlist-add-btn shortlist-add-btn--dark" data-add-id="{{ $item['id'] }}">+ Shortlist</button>
                </div>
              </div>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <div class="explorer-floating-bar" data-reveal>
      <p><strong id="barCount">0 materials</strong> in your project shortlist — compose an instant showroom inquiry for HTMS Chiring Chapori or PMH Amolapatty.</p>
      <button type="button" class="btn btn-brass btn-sheen" id="openDrawerFromBar">Open Shortlist Drawer</button>
    </div>
  </div>
</section>
