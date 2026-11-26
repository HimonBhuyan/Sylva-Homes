@extends('layouts.app')

@section('title', 'Collections — Sylva Home HTMS | Dibrugarh')

@section('content')
  @include('partials.page-banner', [
    'crumb' => 'Collections',
    'eyebrow' => 'HTMS + PMH Material Pillars',
    'heading' => 'Architectural surfaces & timber divisions.',
    'lead' => 'Explore our four core divisions across Chiring Chapori HTMS and South Amolapatty PMH—from 10.5×5.5 ft Italian slabs and 40+ granites to LED vanities and acoustic uPVC systems.',
  ])

  @include('partials.pillars')
  @include('partials.brands')
  @include('partials.atelier')
@endsection
