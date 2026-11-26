<!-- 8. TWO DIBRUGARH SHOWROOMS & CONSULTATION BOOKING -->
<section id="showrooms" class="section-block showrooms-section">
  <div class="container">
    <div class="section-head" data-reveal>
      <div>
        <span class="eyebrow">Visit Sylva Home in Dibrugarh</span>
        <h2>Two specialized showrooms across town.</h2>
      </div>
      <p class="section-head-note">
        Visit our Chiring Chapori HTMS flagship for tiles, stones, sanitaryware &amp; uPVC—or South Amolapatty PMH for ply, mica, louvers &amp; modular kitchens.
      </p>
    </div>

    <div class="showrooms-layout">
      <div class="branches-stack" data-reveal-stagger>
        @foreach ($showrooms as $showroom)
          <article class="branch-card" data-reveal-item>
            <span class="branch-tag">{{ $showroom['tag'] }}</span>
            <h3>{{ $showroom['name'] }}</h3>
            <p class="branch-address">
              {{ $showroom['addressLine1'] }}<br />
              {{ $showroom['addressLine2'] }}
            </p>
            <div class="branch-scope-line">{{ $showroom['scopeNote'] }}</div>
            <div class="branch-meta-row">
              <a href="tel:{{ $showroom['phoneHref'] }}" class="btn btn-primary">Call {{ $showroom['phoneDisplay'] }}</a>
              <a href="{{ $showroom['mapsUrl'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Google Maps &nearr;</a>
            </div>
          </article>
        @endforeach
      </div>

      <div class="booking-panel" id="consultation" data-reveal>
        <h3>Book a Showroom Consultation</h3>
        <p>Reserve time with our material specialists at Chiring Chapori or South Amolapatty.</p>

        <form id="consultationForm" action="{{ route('consultation.submit') }}" method="POST" novalidate>
          @csrf
          <div class="form-grid">
            <div class="form-field">
              <label for="consultName">Full Name *</label>
              <input type="text" id="consultName" name="name" autocomplete="name" placeholder="e.g., Anirban Baruah" required />
            </div>
            <div class="form-field">
              <label for="consultPhone">Phone / WhatsApp *</label>
              <input type="tel" id="consultPhone" name="phone" autocomplete="tel" placeholder="+91 98..." required />
            </div>
            <div class="form-field">
              <label for="consultBranch">Preferred Showroom</label>
              <select id="consultBranch" name="branch">
                <option value="chiring">Chiring Chapori (HTMS)</option>
                <option value="amolapatty">South Amolapatty (PMH)</option>
              </select>
            </div>
            <div class="form-field">
              <label for="consultScope">Project Focus</label>
              <select id="consultScope" name="scope">
                <option value="New Home Construction">New Home Construction</option>
                <option value="10.5x5.5 ft Slabs & Spanish Tiles">10.5×5.5 ft Slabs &amp; Spanish Tiles</option>
                <option value="Granite, Marble & 20mm Quartz">Granite, Marble &amp; 20mm Quartz</option>
                <option value="LED Mirrors, Vanities & Sanitary">LED Mirrors, Vanities &amp; Sanitary</option>
                <option value="uPVC Windows & PMH Doors/Ply">uPVC Windows &amp; PMH Doors/Ply</option>
              </select>
            </div>
            <div class="form-field form-field--full">
              <label for="consultNotes">Site Location &amp; Notes (Optional)</label>
              <textarea id="consultNotes" name="notes" rows="3" placeholder="e.g., 3BHK residence near Graham Bazar, looking for 10.5x5.5 ft living room slabs and Lingel sliders..."></textarea>
            </div>
            <div class="form-field form-field--full">
              <button type="submit" class="btn btn-brass" style="width:100%;">Confirm Consultation Request</button>
            </div>
          </div>
        </form>

        <div class="booking-confirmation" id="bookingConfirmation" role="status" aria-live="polite">
          <h4>Consultation Request Ready</h4>
          <p id="bookingSummaryText"></p>
          <a href="#" id="bookingWhatsappLink" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size:0.82rem;padding:0.68rem 1.2rem;">
            Send Directly via WhatsApp &nearr;
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
