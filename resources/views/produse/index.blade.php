@extends('layouts.app')

@section('title', 'Produse – VOLTA')

@section('content')
<header class="page-heading">
  <h1>Produse</h1>
  <p>Lista produselor va fi afișată aici.</p>
</header>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ url('css/produse.css') }}">
@endpush

