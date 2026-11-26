@extends('layouts.app')

@section('title', 'Tile & Slab Area Calculator — Sylva Home HTMS | Dibrugarh')

@section('content')
  @include('partials.page-banner', [
    'crumb' => 'Tile Calculator',
    'eyebrow' => 'Buyer Guidance · @sylvahomehtms.dibrugarh',
    'heading' => 'Tile & Slab Area Estimator.',
    'lead' => 'Calculate net square footage and exact piece counts for 10.5×5.5 ft Italian slabs, 6×4 ft porcelain, 600×1200mm tiles, and 200×200mm Spanish collections.',
  ])

  @include('partials.calculator')

  <!-- Surface Format & Adhesive Reference Guide -->
  <section class="section-block" style="background-color:var(--bg-travertine);border-top:1px solid var(--border-stone);">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <span class="eyebrow">Format &amp; Installation Guide</span>
          <h2>Choosing the right slab &amp; adhesive pairing.</h2>
        </div>
        <p class="section-head-note">
          Based on our Chiring Chapori buyer-guidance reels and Roff Mason Meetings—match format size, thickness, and fixing care to every room.
        </p>
      </div>

      <div class="spec-guide-grid" data-reveal-stagger>
        @foreach ($surfaceSpecs as $guide)
          <article class="spec-guide-card" data-reveal-item>
            <div class="spec-guide-size">{{ $guide['size'] }}</div>
            <h3>{{ $guide['format'] }}</h3>
            <div class="spec-guide-thick">{{ $guide['thickness'] }}</div>
            <p><strong>Best For:</strong> {{ $guide['bestFor'] }}</p>
            <p class="spec-guide-care"><strong>Fixing Note:</strong> {{ $guide['care'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endsection
