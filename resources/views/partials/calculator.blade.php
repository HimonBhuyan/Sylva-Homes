<!-- 5B. TILE & SLAB AREA ESTIMATOR (INSPIRED BY @sylvahomehtms.dibrugarh REELS) -->
<section id="calculator" class="section-block calculator-section">
  <div class="container">
    <div class="calc-shell" data-reveal>
      <div class="calc-intro">
        <span class="eyebrow">Buyer Guidance · Reel Tool</span>
        <h2>Tile &amp; Slab Area Calculator</h2>
        <p>
          Inspired by our Instagram buyer-guidance reels—estimate how many slabs or boxes you need before visiting our T.R. Phukan Road desk, including a smart 10% cutting &amp; layout buffer.
        </p>

        <div class="calc-presets" aria-label="Quick room size presets">
          <button type="button" class="calc-preset-btn" data-len="18" data-wid="14">Living Hall (18×14 ft)</button>
          <button type="button" class="calc-preset-btn" data-len="12" data-wid="10">Bedroom (12×10 ft)</button>
          <button type="button" class="calc-preset-btn" data-len="9" data-wid="6">Bathroom Floor (9×6 ft)</button>
        </div>
      </div>

      <div class="calc-panel">
        <div class="calc-inputs">
          <div class="form-field">
            <label for="calcLength">Room Length (ft)</label>
            <input type="number" id="calcLength" min="1" max="300" step="0.5" value="18" />
          </div>
          <div class="form-field">
            <label for="calcWidth">Room Width (ft)</label>
            <input type="number" id="calcWidth" min="1" max="300" step="0.5" value="14" />
          </div>
          <div class="form-field form-field--full">
            <label for="calcFormat">Tile / Slab Format</label>
            <select id="calcFormat">
              <option value="57.75" data-label="Italian Slab (10.5×5.5 ft)">Italian Slab (10.5×5.5 ft · 57.75 sf)</option>
              <option value="24" data-label="Large Porcelain (6×4 ft)">Large Porcelain (6×4 ft · 24 sf)</option>
              <option value="7.75" data-label="Architectural Tile (600×1200mm)">Floor/Wall Tile (600×1200mm · 7.75 sf)</option>
              <option value="0.4305" data-label="Spanish Matte (200×200mm)">Spanish Matte (200×200mm · 0.43 sf)</option>
            </select>
          </div>
          <div class="form-field form-field--full">
            <label class="calc-toggle">
              <input type="checkbox" id="calcWastage" checked />
              <span>Include 10% cutting, skirting &amp; pattern-match allowance</span>
            </label>
          </div>
        </div>

        <div class="calc-results" aria-live="polite">
          <div class="calc-stat">
            <span>Net Floor Area</span>
            <strong id="calcNetArea">252 sq.ft</strong>
          </div>
          <div class="calc-stat">
            <span>With Allowance</span>
            <strong id="calcTotalArea">277.2 sq.ft</strong>
          </div>
          <div class="calc-stat calc-stat--highlight">
            <span>Estimated Pieces</span>
            <strong id="calcPieces">5 slabs</strong>
          </div>
        </div>

        <div class="calc-footer-action">
          <a href="#consultation" class="btn btn-primary" id="calcApplyConsultBtn">Attach Estimate to Consultation &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>
