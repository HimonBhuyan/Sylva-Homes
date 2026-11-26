@extends('layouts.app')

@section('title', 'Showrooms & Consultation — Sylva Home HTMS | Dibrugarh')

@section('content')
  @include('partials.page-banner', [
    'crumb' => 'Showrooms',
    'eyebrow' => 'Chiring Chapori HTMS · South Amolapatty PMH',
    'heading' => 'Visit our two Dibrugarh showrooms.',
    'lead' => 'Inspect full-height tile bays, courtyard granite swing-racks, LED mirror vanities, and modular timber finishes—or reserve a consultation slot online.',
  ])

  @include('partials.showrooms')
  @include('partials.atelier')
@endsection
