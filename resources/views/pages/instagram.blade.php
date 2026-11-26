@extends('layouts.app')

@section('title', 'Instagram Lookbook — @sylvahomehtms.dibrugarh | Sylva Home HTMS')

@section('content')
  @include('partials.page-banner', [
    'crumb' => 'Instagram',
    'eyebrow' => '150 Posts · 414 Followers · 4.9 ★ Google Rated',
    'heading' => 'Inside @sylvahomehtms.dibrugarh.',
    'lead' => 'Explore our latest showroom reels, Italian 10.5×5.5 ft slab installations, Roff Mason Meetings, countertop buyer guides, and BAIC Expo Guwahati 2026 showcase.',
  ])

  @include('partials.instagram')

  <section class="section-block" style="padding-top:1rem;">
    <div class="container">
      <div class="expo-feature-card" data-reveal>
        <div>
          <span class="eyebrow" style="color:var(--accent-brass);">Live Exhibition Highlight</span>
          <h2>Exhibiting at BAIC Expo Guwahati 2026</h2>
          <p>
            Visit both <strong>Sylva Home HTMS</strong> and <strong>Sylva Home PMH</strong> divisions together at <strong>AEI, Chandmari Ground, Guwahati</strong> from <strong>26–29 November 2026</strong> (Booth DP 10 · Hall No. 2)—or visit our permanent Dibrugarh showrooms anytime.
          </p>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:0.85rem;">
          <a href="{{ route('showrooms') }}#consultation" class="btn btn-brass btn-sheen">Book Dibrugarh Consultation &rarr;</a>
          <a href="https://www.instagram.com/sylvahomehtms.dibrugarh/" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="color:#FFFFFF;border-color:var(--border-dark);">View Reels on Instagram &nearr;</a>
        </div>
      </div>
    </div>
  </section>
@endsection
