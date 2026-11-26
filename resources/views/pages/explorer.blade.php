@extends('layouts.app')

@section('title', 'Material Explorer — Sylva Home HTMS | Dibrugarh')

@section('content')
  @include('partials.page-banner', [
    'crumb' => 'Material Explorer',
    'eyebrow' => '3D Interactive Spec Gallery',
    'heading' => 'Flip cards to inspect specs & build your shortlist.',
    'lead' => 'Filter curated slabs, Spanish patterned tiles, natural stones, bath suites, and uPVC systems. Your Shortlist stays synced as you browse across pages.',
  ])

  @include('partials.explorer')

  <section class="section-block" style="padding-top:2.5rem;">
    <div class="container">
      <div class="explorer-floating-bar" style="margin-top:0;" data-reveal>
        <p><strong>Need room measurements?</strong> Estimate exact slab or tile counts with a 10% cutting allowance before visiting our showroom.</p>
        <a href="{{ route('calculator') }}" class="btn btn-brass btn-sheen">Open Tile Area Calculator &rarr;</a>
      </div>
    </div>
  </section>
@endsection
