<!-- DEDICATED PAGE HERO BANNER -->
<section class="page-banner">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>{{ $crumb }}</span>
    </nav>
    <span class="eyebrow hero-anim">{{ $eyebrow }}</span>
    <h1 class="page-banner-title hero-anim hero-anim-d1">{{ $heading }}</h1>
    <p class="page-banner-lead hero-anim hero-anim-d2">{{ $lead }}</p>
  </div>
</section>
