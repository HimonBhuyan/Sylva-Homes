@extends('layouts.app')

@section('title', 'Sylva Home HTMS — House of Tiles, Marbles & Sanitary | Dibrugarh')

@section('content')
  @include('partials.hero')
  @include('partials.brands')
  @include('partials.pillars')
  @include('partials.explorer')
  @include('partials.calculator')
  @include('partials.atelier')
  @include('partials.instagram')
  @include('partials.showrooms')
@endsection
